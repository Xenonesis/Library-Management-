// Offline Storage Manager
class OfflineStorage {
    constructor() {
        this.dbName = 'LibraryManagementDB';
        this.dbVersion = 1;
        this.db = null;
        this.init();
    }

    async init() {
        return new Promise((resolve, reject) => {
            const request = indexedDB.open(this.dbName, this.dbVersion);
            
            request.onerror = () => reject(request.error);
            request.onsuccess = () => {
                this.db = request.result;
                resolve(this.db);
            };
            
            request.onupgradeneeded = (event) => {
                const db = event.target.result;
                
                // Create stores for different types of data
                if (!db.objectStoreNames.contains('forms')) {
                    const formStore = db.createObjectStore('forms', { keyPath: 'id', autoIncrement: true });
                    formStore.createIndex('type', 'type', { unique: false });
                    formStore.createIndex('timestamp', 'timestamp', { unique: false });
                }
                
                if (!db.objectStoreNames.contains('drafts')) {
                    const draftStore = db.createObjectStore('drafts', { keyPath: 'formId' });
                    draftStore.createIndex('lastModified', 'lastModified', { unique: false });
                }
                
                if (!db.objectStoreNames.contains('notifications')) {
                    const notificationStore = db.createObjectStore('notifications', { keyPath: 'id', autoIncrement: true });
                    notificationStore.createIndex('read', 'read', { unique: false });
                }
            };
        });
    }

    // Store form data for offline submission
    async storeFormData(type, data, url, method = 'POST') {
        const transaction = this.db.transaction(['forms'], 'readwrite');
        const store = transaction.objectStore('forms');
        
        const formData = {
            type,
            data,
            url,
            method,
            timestamp: Date.now(),
            synced: false
        };
        
        return store.add(formData);
    }

    // Get pending forms for sync
    async getPendingForms() {
        const transaction = this.db.transaction(['forms'], 'readonly');
        const store = transaction.objectStore('forms');
        const index = store.index('timestamp');
        
        return new Promise((resolve, reject) => {
            const request = index.getAll();
            request.onsuccess = () => {
                const forms = request.result.filter(form => !form.synced);
                resolve(forms);
            };
            request.onerror = () => reject(request.error);
        });
    }

    // Mark form as synced
    async markFormSynced(id) {
        const transaction = this.db.transaction(['forms'], 'readwrite');
        const store = transaction.objectStore('forms');
        
        return new Promise((resolve, reject) => {
            const getRequest = store.get(id);
            getRequest.onsuccess = () => {
                const form = getRequest.result;
                if (form) {
                    form.synced = true;
                    const putRequest = store.put(form);
                    putRequest.onsuccess = () => resolve();
                    putRequest.onerror = () => reject(putRequest.error);
                } else {
                    resolve();
                }
            };
            getRequest.onerror = () => reject(getRequest.error);
        });
    }

    // Save form draft
    async saveDraft(formId, data) {
        const transaction = this.db.transaction(['drafts'], 'readwrite');
        const store = transaction.objectStore('drafts');
        
        const draft = {
            formId,
            data,
            lastModified: Date.now()
        };
        
        return store.put(draft);
    }

    // Load form draft
    async loadDraft(formId) {
        const transaction = this.db.transaction(['drafts'], 'readonly');
        const store = transaction.objectStore('drafts');
        
        return new Promise((resolve, reject) => {
            const request = store.get(formId);
            request.onsuccess = () => resolve(request.result);
            request.onerror = () => reject(request.error);
        });
    }

    // Delete draft
    async deleteDraft(formId) {
        const transaction = this.db.transaction(['drafts'], 'readwrite');
        const store = transaction.objectStore('drafts');
        return store.delete(formId);
    }

    // Store notification
    async storeNotification(title, body, data = {}) {
        const transaction = this.db.transaction(['notifications'], 'readwrite');
        const store = transaction.objectStore('notifications');
        
        const notification = {
            title,
            body,
            data,
            timestamp: Date.now(),
            read: false
        };
        
        return store.add(notification);
    }

    // Get unread notifications
    async getUnreadNotifications() {
        const transaction = this.db.transaction(['notifications'], 'readonly');
        const store = transaction.objectStore('notifications');
        const index = store.index('read');
        
        return new Promise((resolve, reject) => {
            const request = index.getAll(false);
            request.onsuccess = () => resolve(request.result);
            request.onerror = () => reject(request.error);
        });
    }

    // Mark notification as read
    async markNotificationRead(id) {
        const transaction = this.db.transaction(['notifications'], 'readwrite');
        const store = transaction.objectStore('notifications');
        
        return new Promise((resolve, reject) => {
            const getRequest = store.get(id);
            getRequest.onsuccess = () => {
                const notification = getRequest.result;
                if (notification) {
                    notification.read = true;
                    const putRequest = store.put(notification);
                    putRequest.onsuccess = () => resolve();
                    putRequest.onerror = () => reject(putRequest.error);
                } else {
                    resolve();
                }
            };
            getRequest.onerror = () => reject(getRequest.error);
        });
    }

    // Clear old data
    async clearOldData(daysOld = 30) {
        const cutoffTime = Date.now() - (daysOld * 24 * 60 * 60 * 1000);
        
        // Clear old synced forms
        const formTransaction = this.db.transaction(['forms'], 'readwrite');
        const formStore = formTransaction.objectStore('forms');
        const formIndex = formStore.index('timestamp');
        
        const formRequest = formIndex.openCursor(IDBKeyRange.upperBound(cutoffTime));
        formRequest.onsuccess = (event) => {
            const cursor = event.target.result;
            if (cursor) {
                if (cursor.value.synced) {
                    cursor.delete();
                }
                cursor.continue();
            }
        };

        // Clear old notifications
        const notificationTransaction = this.db.transaction(['notifications'], 'readwrite');
        const notificationStore = notificationTransaction.objectStore('notifications');
        
        const notificationRequest = notificationStore.openCursor();
        notificationRequest.onsuccess = (event) => {
            const cursor = event.target.result;
            if (cursor) {
                if (cursor.value.timestamp < cutoffTime && cursor.value.read) {
                    cursor.delete();
                }
                cursor.continue();
            }
        };
    }
}

// Initialize offline storage
const offlineStorage = new OfflineStorage();

// Export for use in other scripts
window.OfflineStorage = OfflineStorage;
window.offlineStorage = offlineStorage;
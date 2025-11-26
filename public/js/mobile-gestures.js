// Mobile Gestures and Touch Interactions
class MobileGestures {
    constructor() {
        this.touchStartX = 0;
        this.touchStartY = 0;
        this.touchEndX = 0;
        this.touchEndY = 0;
        this.swipeThreshold = 50;
        this.tapThreshold = 10;
        this.longPressThreshold = 500;
        this.activeElement = null;
        this.longPressTimer = null;
        this.init();
    }

    init() {
        this.setupTableSwipes();
        this.setupPullToRefresh();
        this.setupLongPress();
        this.setupDoubleTap();
        this.setupCardSwipes();
    }

    // Setup swipe actions for table rows
    setupTableSwipes() {
        document.addEventListener('DOMContentLoaded', () => {
            const tables = document.querySelectorAll('.table tbody');
            
            tables.forEach(table => {
                table.addEventListener('touchstart', this.handleTouchStart.bind(this), { passive: true });
                table.addEventListener('touchmove', this.handleTouchMove.bind(this), { passive: false });
                table.addEventListener('touchend', this.handleTouchEnd.bind(this), { passive: true });
            });
        });
    }

    handleTouchStart(e) {
        const row = e.target.closest('tr');
        if (!row) return;

        this.activeElement = row;
        this.touchStartX = e.touches[0].clientX;
        this.touchStartY = e.touches[0].clientY;
        
        // Add touch feedback
        row.style.transition = 'none';
        row.style.backgroundColor = 'var(--table-row-hover)';
        
        // Start long press timer
        this.longPressTimer = setTimeout(() => {
            this.handleLongPress(row);
        }, this.longPressThreshold);
    }

    handleTouchMove(e) {
        if (!this.activeElement) return;

        const currentX = e.touches[0].clientX;
        const currentY = e.touches[0].clientY;
        const deltaX = currentX - this.touchStartX;
        const deltaY = currentY - this.touchStartY;

        // Clear long press if moved too much
        if (Math.abs(deltaX) > this.tapThreshold || Math.abs(deltaY) > this.tapThreshold) {
            clearTimeout(this.longPressTimer);
        }

        // Handle horizontal swipe
        if (Math.abs(deltaX) > Math.abs(deltaY) && Math.abs(deltaX) > this.tapThreshold) {
            e.preventDefault();
            
            // Apply swipe transform
            this.activeElement.style.transform = `translateX(${deltaX}px)`;
            
            // Show swipe actions
            this.showSwipeActions(this.activeElement, deltaX);
        }
    }

    handleTouchEnd(e) {
        if (!this.activeElement) return;

        clearTimeout(this.longPressTimer);
        
        this.touchEndX = e.changedTouches[0].clientX;
        this.touchEndY = e.changedTouches[0].clientY;
        
        const deltaX = this.touchEndX - this.touchStartX;
        const deltaY = this.touchEndY - this.touchStartY;
        
        // Reset styles
        this.activeElement.style.transition = 'all 0.3s ease';
        this.activeElement.style.backgroundColor = '';
        
        // Handle swipe actions
        if (Math.abs(deltaX) > this.swipeThreshold) {
            this.handleSwipeAction(this.activeElement, deltaX);
        } else {
            // Reset position
            this.activeElement.style.transform = '';
            this.hideSwipeActions(this.activeElement);
        }
        
        // Handle tap
        if (Math.abs(deltaX) < this.tapThreshold && Math.abs(deltaY) < this.tapThreshold) {
            this.handleTap(this.activeElement);
        }
        
        this.activeElement = null;
    }

    showSwipeActions(row, deltaX) {
        let actionsContainer = row.querySelector('.swipe-actions');
        
        if (!actionsContainer) {
            actionsContainer = document.createElement('div');
            actionsContainer.className = 'swipe-actions';
            
            // Determine actions based on row content
            const actions = this.getRowActions(row);
            actionsContainer.innerHTML = actions;
            
            row.appendChild(actionsContainer);
        }
        
        actionsContainer.style.display = 'flex';
        
        // Position actions based on swipe direction
        if (deltaX > 0) {
            // Swipe right - show left actions
            actionsContainer.style.left = '0';
            actionsContainer.style.right = 'auto';
            actionsContainer.classList.add('left-actions');
        } else {
            // Swipe left - show right actions
            actionsContainer.style.right = '0';
            actionsContainer.style.left = 'auto';
            actionsContainer.classList.add('right-actions');
        }
    }

    hideSwipeActions(row) {
        const actionsContainer = row.querySelector('.swipe-actions');
        if (actionsContainer) {
            actionsContainer.style.display = 'none';
        }
    }

    getRowActions(row) {
        const editBtn = row.querySelector('.btn-secondary');
        const deleteBtn = row.querySelector('.btn-danger');
        const assignBtn = row.querySelector('.btn-success');
        
        let actions = '';
        
        if (editBtn) {
            actions += `<button class="swipe-action edit-action" onclick="window.location.href='${editBtn.href}'">
                <span>✏️</span>
                <span>Edit</span>
            </button>`;
        }
        
        if (deleteBtn) {
            actions += `<button class="swipe-action delete-action" onclick="if(confirm('Are you sure?')) ${deleteBtn.closest('form')?.outerHTML || ''}">
                <span>🗑️</span>
                <span>Delete</span>
            </button>`;
        }
        
        if (assignBtn) {
            actions += `<button class="swipe-action assign-action" onclick="window.location.href='${assignBtn.href}'">
                <span>📚</span>
                <span>Assign</span>
            </button>`;
        }
        
        // Default actions
        if (!actions) {
            actions = `<button class="swipe-action info-action">
                <span>ℹ️</span>
                <span>Info</span>
            </button>`;
        }
        
        return actions;
    }

    handleSwipeAction(row, deltaX) {
        if (Math.abs(deltaX) > this.swipeThreshold * 2) {
            // Strong swipe - execute primary action
            if (deltaX > 0) {
                // Right swipe - edit action
                const editBtn = row.querySelector('.btn-secondary');
                if (editBtn) editBtn.click();
            } else {
                // Left swipe - delete action
                const deleteBtn = row.querySelector('.btn-danger');
                if (deleteBtn && confirm('Are you sure you want to delete this item?')) {
                    deleteBtn.click();
                }
            }
        }
        
        // Reset position after action
        setTimeout(() => {
            row.style.transform = '';
            this.hideSwipeActions(row);
        }, 300);
    }

    handleTap(row) {
        // Add tap feedback
        row.style.backgroundColor = 'var(--table-row-hover)';
        setTimeout(() => {
            row.style.backgroundColor = '';
        }, 150);
    }

    handleLongPress(row) {
        // Show context menu or additional options
        this.showContextMenu(row);
        
        // Haptic feedback if available
        if (navigator.vibrate) {
            navigator.vibrate(50);
        }
    }

    showContextMenu(row) {
        // Remove existing context menus
        document.querySelectorAll('.context-menu').forEach(menu => menu.remove());
        
        const contextMenu = document.createElement('div');
        contextMenu.className = 'context-menu';
        contextMenu.innerHTML = `
            <div class="context-menu-item" onclick="this.closest('.context-menu').remove()">
                <span>📋</span>
                <span>Copy Info</span>
            </div>
            <div class="context-menu-item" onclick="this.closest('.context-menu').remove()">
                <span>📤</span>
                <span>Share</span>
            </div>
            <div class="context-menu-item" onclick="this.closest('.context-menu').remove()">
                <span>⭐</span>
                <span>Bookmark</span>
            </div>
        `;
        
        // Position context menu
        const rect = row.getBoundingClientRect();
        contextMenu.style.position = 'fixed';
        contextMenu.style.top = `${rect.top + rect.height / 2}px`;
        contextMenu.style.left = `${rect.left + rect.width / 2}px`;
        contextMenu.style.transform = 'translate(-50%, -50%)';
        
        document.body.appendChild(contextMenu);
        
        // Auto-hide after 3 seconds
        setTimeout(() => {
            if (contextMenu.parentNode) {
                contextMenu.remove();
            }
        }, 3000);
    }

    // Setup pull-to-refresh
    setupPullToRefresh() {
        let startY = 0;
        let currentY = 0;
        let pullDistance = 0;
        const threshold = 100;
        let refreshIndicator = null;

        document.addEventListener('touchstart', (e) => {
            if (window.scrollY === 0) {
                startY = e.touches[0].pageY;
            }
        }, { passive: true });

        document.addEventListener('touchmove', (e) => {
            if (window.scrollY === 0 && startY) {
                currentY = e.touches[0].pageY;
                pullDistance = currentY - startY;

                if (pullDistance > 0) {
                    e.preventDefault();
                    
                    if (!refreshIndicator) {
                        refreshIndicator = this.createRefreshIndicator();
                    }
                    
                    const progress = Math.min(pullDistance / threshold, 1);
                    this.updateRefreshIndicator(refreshIndicator, progress, pullDistance >= threshold);
                    
                    document.body.style.transform = `translateY(${Math.min(pullDistance / 2, 50)}px)`;
                }
            }
        }, { passive: false });

        document.addEventListener('touchend', () => {
            if (pullDistance >= threshold) {
                this.triggerRefresh();
            }
            
            // Reset
            document.body.style.transform = '';
            if (refreshIndicator) {
                refreshIndicator.remove();
                refreshIndicator = null;
            }
            startY = 0;
            pullDistance = 0;
        }, { passive: true });
    }

    createRefreshIndicator() {
        const indicator = document.createElement('div');
        indicator.className = 'pull-refresh-indicator';
        indicator.innerHTML = `
            <div class="refresh-spinner"></div>
            <span class="refresh-text">Pull to refresh</span>
        `;
        document.body.appendChild(indicator);
        return indicator;
    }

    updateRefreshIndicator(indicator, progress, canRefresh) {
        const spinner = indicator.querySelector('.refresh-spinner');
        const text = indicator.querySelector('.refresh-text');
        
        spinner.style.transform = `rotate(${progress * 360}deg)`;
        text.textContent = canRefresh ? 'Release to refresh' : 'Pull to refresh';
        indicator.style.opacity = progress;
    }

    triggerRefresh() {
        // Show loading state
        const indicator = document.querySelector('.pull-refresh-indicator');
        if (indicator) {
            indicator.querySelector('.refresh-text').textContent = 'Refreshing...';
            indicator.querySelector('.refresh-spinner').style.animation = 'spin 1s linear infinite';
        }
        
        // Refresh the page or reload data
        setTimeout(() => {
            window.location.reload();
        }, 1000);
    }

    // Setup double tap to zoom/focus
    setupDoubleTap() {
        let lastTap = 0;
        
        document.addEventListener('touchend', (e) => {
            const currentTime = new Date().getTime();
            const tapLength = currentTime - lastTap;
            
            if (tapLength < 500 && tapLength > 0) {
                // Double tap detected
                this.handleDoubleTap(e.target);
            }
            
            lastTap = currentTime;
        });
    }

    handleDoubleTap(element) {
        const card = element.closest('.card');
        const statCard = element.closest('.stat-card');
        
        if (card || statCard) {
            // Zoom effect for cards
            const target = card || statCard;
            target.style.transform = 'scale(1.05)';
            target.style.zIndex = '1000';
            
            setTimeout(() => {
                target.style.transform = '';
                target.style.zIndex = '';
            }, 300);
        }
    }

    // Setup card swipe gestures
    setupCardSwipes() {
        document.addEventListener('DOMContentLoaded', () => {
            const cards = document.querySelectorAll('.card, .stat-card');
            
            cards.forEach(card => {
                let startX = 0;
                let currentX = 0;
                
                card.addEventListener('touchstart', (e) => {
                    startX = e.touches[0].clientX;
                }, { passive: true });
                
                card.addEventListener('touchmove', (e) => {
                    currentX = e.touches[0].clientX;
                    const deltaX = currentX - startX;
                    
                    if (Math.abs(deltaX) > 10) {
                        card.style.transform = `translateX(${deltaX * 0.1}px) rotateY(${deltaX * 0.1}deg)`;
                    }
                }, { passive: true });
                
                card.addEventListener('touchend', () => {
                    card.style.transform = '';
                }, { passive: true });
            });
        });
    }
}

// Initialize mobile gestures
const mobileGestures = new MobileGestures();

// Export for use in other scripts
window.MobileGestures = MobileGestures;
window.mobileGestures = mobileGestures;
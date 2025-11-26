<?php

namespace App\Enums;

enum UserRole: string
{
    case ADMIN = 'admin';
    case LIBRARIAN = 'librarian';
    case STUDENT = 'student';
    case STAFF = 'staff';

    /**
     * Get all role values
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get role display name
     */
    public function getDisplayName(): string
    {
        return match($this) {
            self::ADMIN => 'Administrator',
            self::LIBRARIAN => 'Librarian',
            self::STUDENT => 'Student',
            self::STAFF => 'Staff Member',
        };
    }

    /**
     * Get role description
     */
    public function getDescription(): string
    {
        return match($this) {
            self::ADMIN => 'Full system access with user management capabilities',
            self::LIBRARIAN => 'Manage books, students, and lending operations',
            self::STUDENT => 'Browse books and manage personal loans',
            self::STAFF => 'Limited access to library operations',
        };
    }

    /**
     * Get role permissions
     */
    public function getPermissions(): array
    {
        return match($this) {
            self::ADMIN => [
                'manage_users',
                'manage_books',
                'manage_students',
                'manage_loans',
                'view_reports',
                'system_settings'
            ],
            self::LIBRARIAN => [
                'manage_books',
                'manage_students',
                'manage_loans',
                'view_reports'
            ],
            self::STUDENT => [
                'view_books',
                'view_own_loans'
            ],
            self::STAFF => [
                'view_books',
                'view_reports',
                'manage_loans'
            ],
        };
    }

    /**
     * Check if role has permission
     */
    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->getPermissions());
    }

    /**
     * Get role color for UI
     */
    public function getColor(): string
    {
        return match($this) {
            self::ADMIN => '#dc3545',      // Red
            self::LIBRARIAN => '#007bff',  // Blue
            self::STUDENT => '#28a745',    // Green
            self::STAFF => '#ffc107',      // Yellow
        };
    }
}
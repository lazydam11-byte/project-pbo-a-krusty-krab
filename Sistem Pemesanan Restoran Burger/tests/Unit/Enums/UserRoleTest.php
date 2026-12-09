<?php

namespace Tests\Unit\Enums;

use App\Enums\UserRole;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class UserRoleTest extends TestCase
{
    public static function permissionMatrix(): array
    {
        //                      peran               staff  kelola menu  konfirmasi order
        return [
            'customer' => [UserRole::CUSTOMER, false, false, false],
            'cashier' => [UserRole::CASHIER, true, false, true],
            'manager' => [UserRole::MANAGER, true, true, false],
        ];
    }

    #[DataProvider('permissionMatrix')]
    public function test_hak_akses_per_peran(UserRole $role, bool $staff, bool $manageMenu, bool $confirmOrder): void
    {
        $this->assertSame($staff, $role->isStaff());
        $this->assertSame($manageMenu, $role->canManageMenu());
        $this->assertSame($confirmOrder, $role->canConfirmOrder());
    }

    public function test_peran_tidak_dikenal_ditolak(): void
    {
        $this->assertNull(UserRole::tryFrom('admin'));
    }
}

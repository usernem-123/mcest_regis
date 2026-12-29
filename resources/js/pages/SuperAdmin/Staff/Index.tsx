
import { Head, useForm , router } from '@inertiajs/react';
import { useState } from 'react';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';

type Role = {
    role_id: number;
    role_name: string;
};

type StaffMember = {
    id: number;
    name: string;
    email: string;
    roles: Role[];
};

type Props = {
    staff: {
        data: StaffMember[];
        current_page: number;
        last_page: number;
        total: number;
    };
    roles:Role[]
};

export default function Index({ staff , roles }: Props) {
    const [open, setOpen] = useState(false);
    const [editingStaff , setEditingStaff] = useState<StaffMember | null>(null)

    const { data, setData, post, processing, errors, reset } = useForm({
        first_name: '',
        middle_name: '',
        last_name: '',
        email: '',
    });
    
    const editForm = useForm({
        name: '',
        email: '',
    });

    const openEdit = (staff: StaffMember) => {
        setEditingStaff(staff);
        editForm.setData({
            name: staff.name,
            email: staff.email,
        });
    };

    const submitEdit = (e: React.FormEvent) => {
        e.preventDefault();

        if (!editingStaff) return;

        editForm.put(`/super-admin/staff/${editingStaff.id}`, {
            onSuccess: () => setEditingStaff(null),
        });
    };
    
    const deleteStaff = (member: StaffMember) => {
        if(!confirm(`Delete ${member.name}? `)) return
        
        router.delete(`/super-admin/staff/${member.id}`)
    }

    function submitStaff(e: React.FormEvent) {
        e.preventDefault();

        post('/super-admin/staff', {
            onSuccess: () => {
                reset();
                setOpen(false);
            },
        });
    }
    
    const [roleStaff, setRoleStaff] = useState<StaffMember | null>(null);

    type RoleFormData = {
        role_ids: number[];
    };

    const roleForm = useForm<RoleFormData>({
        role_ids: [],
    });

    const openRoleDialog = (member: StaffMember) => {
        setRoleStaff(member);

        roleForm.setData(
            'role_ids',
            member.roles.map((role) => role.role_id)
        );
    };

    const toggleRole = (roleId: number) => {
        const current = roleForm.data.role_ids;

        roleForm.setData(
            'role_ids',
            current.includes(roleId)
                ? current.filter((id) => id !== roleId)
                : [...current, roleId]
        );
    };

    const submitRoles = (e: React.FormEvent) => {
        e.preventDefault();

        if (!roleStaff) return;

        roleForm.put(`/super-admin/staff/${roleStaff.id}/role`, {
            onSuccess: () => setRoleStaff(null),
        });
    };
    

    return (
        <>
            <Head title="Staff Management" />

            <div className="space-y-6 p-6">

                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-2xl font-semibold">
                            Staff Management
                        </h1>
                        <p className="text-sm text-neutral-500">
                            Manage staff accounts and roles.
                        </p>
                    </div>

                    <Dialog open={open} onOpenChange={setOpen}>
                        <DialogTrigger asChild>
                            <Button>Add Staff</Button>
                        </DialogTrigger>

                        <DialogContent>
                            <DialogHeader>
                                <DialogTitle>Add Staff</DialogTitle>
                                <DialogDescription>
                                    Enter the staff member's information.
                                </DialogDescription>
                            </DialogHeader>

                            <form onSubmit={submitStaff} className="space-y-4">

                                <div className="space-y-2">
                                    <Label>First Name</Label>
                                    <Input
                                        value={data.first_name}
                                        onChange={e => setData('first_name', e.target.value)}
                                    />
                                    {errors.first_name && (
                                        <p className="text-sm text-red-500">{errors.first_name}</p>
                                    )}
                                </div>

                                <div className="space-y-2">
                                    <Label>Middle Name</Label>
                                    <Input
                                        value={data.middle_name}
                                        onChange={e => setData('middle_name', e.target.value)}
                                    />
                                    {errors.middle_name && (
                                        <p className="text-sm text-red-500">{errors.middle_name}</p>
                                    )}
                                </div>

                                <div className="space-y-2">
                                    <Label>Last Name</Label>
                                    <Input
                                        value={data.last_name}
                                        onChange={e => setData('last_name', e.target.value)}
                                    />
                                    {errors.last_name && (
                                        <p className="text-sm text-red-500">{errors.last_name}</p>
                                    )}
                                </div>

                                <div className="space-y-2">
                                    <Label>Email</Label>
                                    <Input
                                        type="email"
                                        value={data.email}
                                        onChange={e => setData('email', e.target.value)}
                                    />
                                    {errors.email && (
                                        <p className="text-sm text-red-500">{errors.email}</p>
                                    )}
                                </div>

                                <DialogFooter>
                                    <Button
                                        type="submit"
                                        disabled={processing}
                                    >
                                        {processing ? 'Creating...' : 'Create Staff'}
                                    </Button>
                                </DialogFooter>

                            </form>
                        </DialogContent>
                    </Dialog>
                    
                    <Dialog
                        open={editingStaff !== null}
                        onOpenChange={(open) => {
                            if (!open) setEditingStaff(null);
                        }}
                    >
                        <DialogContent>
                            <DialogHeader>
                                <DialogTitle>Edit Staff</DialogTitle>
                                <DialogDescription>
                                    Update staff account information.
                                </DialogDescription>
                            </DialogHeader>

                            <form onSubmit={submitEdit} className="space-y-4">
                                <div>
                                    <Label htmlFor="edit-name">Full Name</Label>
                                    <Input
                                        id="edit-name"
                                        value={editForm.data.name}
                                        onChange={(e) => editForm.setData('name', e.target.value)}
                                    />
                                </div>

                                <div>
                                    <Label htmlFor="edit-email">Email</Label>
                                    <Input
                                        id="edit-email"
                                        type="email"
                                        value={editForm.data.email}
                                        onChange={(e) => editForm.setData('email', e.target.value)}
                                    />
                                </div>

                                <Button type="submit" disabled={editForm.processing}>
                                    {editForm.processing ? 'Saving...' : 'Save Changes'}
                                </Button>
                            </form>
                        </DialogContent>
                    </Dialog>
                    
                    <Dialog
                        open={roleStaff !== null}
                        onOpenChange={(open) => {
                            if (!open) setRoleStaff(null);
                        }}
                    >
                        <DialogContent>
                            <DialogHeader>
                                <DialogTitle>Assign Staff Roles</DialogTitle>
                                <DialogDescription>
                                    Select one or more roles for {roleStaff?.name}.
                                </DialogDescription>
                            </DialogHeader>

                            <form onSubmit={submitRoles} className="space-y-4">
                                <div className="grid grid-cols-2 gap-3">
                                    {roles.map((role) => {
                                        const selected = roleForm.data.role_ids.includes(
                                            role.role_id
                                        );

                                        return (
                                            <Button
                                                key={role.role_id}
                                                type="button"
                                                variant={selected ? 'default' : 'outline'}
                                                className="justify-between"
                                                onClick={() => toggleRole(role.role_id)}
                                            >
                                                {role.role_name}

                                                {selected && (
                                                    <span>✓</span>
                                                )}
                                            </Button>
                                        );
                                    })}
                                </div>

                                {roleForm.errors.role_ids && (
                                    <p className="text-sm text-red-500">
                                        {roleForm.errors.role_ids}
                                    </p>
                                )}

                                <DialogFooter>
                                    <Button
                                        type="submit"
                                        disabled={roleForm.processing || roleForm.data.role_ids.length === 0}
                                    >
                                        {roleForm.processing ? 'Saving...' : 'Save Roles'}
                                    </Button>
                                </DialogFooter>
                            </form>
                        </DialogContent>
                    </Dialog>
                </div>

                <div className="rounded-lg border p-4">
                    <p className="text-sm text-neutral-500">Total Staff</p>
                    <p className="text-3xl font-semibold">{staff.total}</p>
                </div>

                <div className="overflow-hidden rounded-lg border">
                    <table className="w-full text-left text-sm">
                        <thead className="bg-neutral-100 text-neutral-900">
                            <tr>
                                <th className="p-3">Name</th>
                                <th className="p-3">Email</th>
                                <th className="p-3">Role</th>
                                <th className="p-3">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            {staff.data.map(member => (
                                <tr key={member.id} className="border-t">
                                    <td className="p-3">{member.name}</td>
                                    <td className="p-3">{member.email}</td>
                                    <td className="p-3">
                                        <div className="grid grid-cols-2 lg:grid-cols-3 gap-2 max-w-md">
                                            {member.roles.map((role) => (
                                                <span
                                                    key={role.role_id}
                                                    className="rounded-md border px-3 py-2 text-xs text-center whitespace-nowrap"
                                                >
                                                    {role.role_name}
                                                </span>
                                            ))}
                                        </div>
                                    </td>
                                    <td className="p-3">
                                        <Button
                                            className="mx-1"
                                            variant="outline"
                                            size="sm"
                                            onClick={() => openEdit(member)}
                                        >
                                            Edit
                                        </Button>
                                        
                                        <Button
                                            className = "mx-1"
                                            variant="destructive"
                                            size="sm"
                                            onClick={ () => deleteStaff(member) }
                                        >
                                            Delete
                                        </Button>
                                        
                                        <Button
                                            variant="outline"
                                            size="sm"
                                            onClick={() => openRoleDialog(member)}
                                        >
                                            Roles
                                        </Button>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>

            </div>
        </>
    );
}

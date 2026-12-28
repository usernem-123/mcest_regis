
    import { Head } from '@inertiajs/react';

    type Role = {
        id: number;
        name: string;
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
    };

    export default function Index({ staff }: Props) {
        return (
            <>
                <Head title="Staff Management" />

                <div className="p-6 space-y-6">

                    {/* Page heading */}
                    <div>
                        <h1 className="text-2xl font-semibold">
                            MCEST REGISTRAR
                        </h1>
                        <p className="text-sm text-neutral-500">
                            Manage staff accounts and roles.
                        </p>
                    </div>

                    {/* Total staff */}
                    <div className="border rounded-lg p-4">
                        <p className="text-sm text-neutral-500">
                            Total Staff
                        </p>

                        <p className="text-3xl font-semibold">
                            {staff.total}
                        </p>
                    </div>

                    {/* Staff table */}
                    <div className="border rounded-lg overflow-hidden">
                        <table className="w-full text-sm text-left">
                            <thead className="bg-neutral-100">
                                <tr>
                                    <th className="p-3">Name</th>
                                    <th className="p-3">Email</th>
                                    <th className="p-3">Role</th>
                                </tr>
                            </thead>

                            <tbody>
                                {staff.data.map((member) => (
                                    <tr key={member.id} className="border-t">
                                        <td className="p-3">{member.name}</td>
                                        <td className="p-3">{member.email}</td>
                                        <td className="p-3">
                                            <div className="flex flex-wrap gap-1">
                                                {member.roles.map((role) => (
                                                    <span
                                                        key={role.id}
                                                        className="rounded-full border px-3 py-1 text-xs"
                                                    >
                                                        {role.name}
                                                    </span>
                                                ))}
                                            </div>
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

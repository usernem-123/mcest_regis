
import { Head } from '@inertiajs/react';
import { useEffect, useState } from 'react';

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
} from '@/components/ui/dialog';

type Program = {
    program_id: number;
    program_code: string;
    program_name: string;
};

type Student = {
    student_id: number;
    program_id: number;
    student_number: string;
    first_name: string;
    middle_name: string | null;
    last_name: string;
    birth_date: string;
    sex: string;
    email: string | null;
    contact_number: string | null;
    address: string;
    status: string;
    program?: Program;
};

type StudentForm = {
    program_id: string;
    student_number: string;
    first_name: string;
    middle_name: string;
    last_name: string;
    birth_date: string;
    sex: string;
    email: string;
    contact_number: string;
    address: string;
    status: string;
};

const emptyForm: StudentForm = {
    program_id: '',
    student_number: '',
    first_name: '',
    middle_name: '',
    last_name: '',
    birth_date: '',
    sex: '',
    email: '',
    contact_number: '',
    address: '',
    status: 'Active',
};

export default function Index() {
    const [students, setStudents] = useState<Student[]>([]);
    const [loading, setLoading] = useState(true);
    const [dialogOpen, setDialogOpen] = useState(false);
    const [editingStudent, setEditingStudent] = useState<Student | null>(null);
    const [form, setForm] = useState<StudentForm>(emptyForm);
    const [saving, setSaving] = useState(false);
    const [error, setError] = useState('');

    // GET STUDENTS
    const fetchStudents = async () => {
        try {
            setLoading(true);

            const response = await fetch('/api/students');

            if (!response.ok) {
                throw new Error('Failed to fetch students.');
            }

            const data = await response.json();

            setStudents(data.data);
        } catch (err) {
            setError('Unable to load student records.');
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        fetchStudents();
    }, []);

    // OPEN ADD DIALOG
    const openAdd = () => {
        setEditingStudent(null);
        setForm(emptyForm);
        setError('');
        setDialogOpen(true);
    };

    // OPEN EDIT DIALOG
    const openEdit = (student: Student) => {
        setEditingStudent(student);

        setForm({
            program_id: String(student.program_id),
            student_number: student.student_number,
            first_name: student.first_name,
            middle_name: student.middle_name ?? '',
            last_name: student.last_name,
            birth_date: student.birth_date?.slice(0, 10) ?? '',
            sex: student.sex,
            email: student.email ?? '',
            contact_number: student.contact_number ?? '',
            address: student.address,
            status: student.status,
        });

        setError('');
        setDialogOpen(true);
    };

    // HANDLE INPUT CHANGES
    const handleChange = (
        e: React.ChangeEvent<HTMLInputElement | HTMLSelectElement | HTMLTextAreaElement>
    ) => {
        setForm({
            ...form,
            [e.target.name]: e.target.value,
        });
    };

    // CREATE / UPDATE STUDENT
    const submitStudent = async (e: React.FormEvent<HTMLFormElement>) => {
        e.preventDefault();

        setSaving(true);
        setError('');

        const url = editingStudent
            ? `/api/students/${editingStudent.student_id}`
            : '/api/students';

        const method = editingStudent ? 'PUT' : 'POST';

        try {
            const response = await fetch(url, {
                method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN':
                        document.querySelector<HTMLMetaElement>(
                            'meta[name="csrf-token"]'
                        )?.content ?? '',
                },
                body: JSON.stringify({
                    ...form,
                    program_id: Number(form.program_id),
                    middle_name: form.middle_name || null,
                    email: form.email || null,
                    contact_number: form.contact_number || null,
                }),
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(
                    data.message || 'Unable to save student.'
                );
            }

            setDialogOpen(false);
            setForm(emptyForm);
            setEditingStudent(null);

            await fetchStudents();
        } catch (err) {
            setError(
                err instanceof Error
                    ? err.message
                    : 'Something went wrong.'
            );
        } finally {
            setSaving(false);
        }
    };

    // DELETE STUDENT
    const deleteStudent = async (id: number) => {
        if (!confirm('Are you sure you want to delete this student?')) {
            return;
        }

        try {
            const response = await fetch(`/api/students/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN':
                        document.querySelector<HTMLMetaElement>(
                            'meta[name="csrf-token"]'
                        )?.content ?? '',
                },
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Delete failed.');
            }

            await fetchStudents();
        } catch (err) {
            alert(
                err instanceof Error
                    ? err.message
                    : 'Unable to delete student.'
            );
        }
    };

    return (
        <>
            <Head title="Student Records" />

            <div className="space-y-6 p-6">

                {/* HEADER */}
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-2xl font-bold">
                            Student Records
                        </h1>

                        <p className="text-sm text-muted-foreground">
                            Manage student records.
                        </p>
                    </div>

                    <Button onClick={openAdd}>
                        Add Student
                    </Button>
                </div>

                {/* TOTAL STUDENTS */}
                <div className="rounded-lg border p-4">
                    <p className="text-sm text-muted-foreground">
                        Total Students
                    </p>

                    <h2 className="text-2xl font-bold">
                        {students.length}
                    </h2>
                </div>

                {/* STUDENT TABLE */}
                <div className="rounded-lg border">
                    {loading ? (
                        <p className="p-6 text-center">
                            Loading students...
                        </p>
                    ) : error && students.length === 0 ? (
                        <p className="p-6 text-center text-red-500">
                            {error}
                        </p>
                    ) : students.length === 0 ? (
                        <p className="p-6 text-center text-muted-foreground">
                            No students found.
                        </p>
                    ) : (
                        <div className="overflow-x-auto">
                            <table className="w-full text-sm">
                                <thead className="border-b bg-muted/50">
                                    <tr>
                                        <th className="p-4 text-left">
                                            Student Number
                                        </th>
                                        <th className="p-4 text-left">
                                            Name
                                        </th>
                                        <th className="p-4 text-left">
                                            Program
                                        </th>
                                        <th className="p-4 text-left">
                                            Email
                                        </th>
                                        <th className="p-4 text-left">
                                            Status
                                        </th>
                                        <th className="p-4 text-right">
                                            Actions
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    {students.map((student) => (
                                        <tr
                                            key={student.student_id}
                                            className="border-b"
                                        >
                                            <td className="p-4">
                                                {student.student_number}
                                            </td>

                                            <td className="p-4">
                                                {student.first_name}{' '}
                                                {student.middle_name
                                                    ? `${student.middle_name} `
                                                    : ''}
                                                {student.last_name}
                                            </td>

                                            <td className="p-4">
                                                {student.program?.program_name ?? 'N/A'}
                                            </td>

                                            <td className="p-4">
                                                {student.email ?? 'N/A'}
                                            </td>

                                            <td className="p-4">
                                                {student.status}
                                            </td>

                                            <td className="p-4">
                                                <div className="flex justify-end gap-2">
                                                    <Button
                                                        size="sm"
                                                        variant="outline"
                                                        onClick={() =>
                                                            openEdit(student)
                                                        }
                                                    >
                                                        Edit
                                                    </Button>

                                                    <Button
                                                        size="sm"
                                                        variant="destructive"
                                                        onClick={() =>
                                                            deleteStudent(
                                                                student.student_id
                                                            )
                                                        }
                                                    >
                                                        Delete
                                                    </Button>
                                                </div>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    )}
                </div>

                {/* ADD / EDIT DIALOG */}
                <Dialog
                    open={dialogOpen}
                    onOpenChange={setDialogOpen}
                >
                    <DialogContent className="max-h-[90vh] overflow-y-auto sm:max-w-[600px]">
                        <DialogHeader>
                            <DialogTitle>
                                {editingStudent
                                    ? 'Edit Student'
                                    : 'Add Student'}
                            </DialogTitle>

                            <DialogDescription>
                                Enter the student information below.
                            </DialogDescription>
                        </DialogHeader>

                        <form
                            onSubmit={submitStudent}
                            className="space-y-4"
                        >
                            {error && (
                                <p className="text-sm text-red-500">
                                    {error}
                                </p>
                            )}

                            <div className="space-y-2">
                                <Label>Program ID</Label>
                                <Input
                                    name="program_id"
                                    type="number"
                                    value={form.program_id}
                                    onChange={handleChange}
                                    required
                                />
                            </div>

                            <div className="space-y-2">
                                <Label>Student Number</Label>
                                <Input
                                    name="student_number"
                                    value={form.student_number}
                                    onChange={handleChange}
                                    required
                                />
                            </div>

                            <div className="grid grid-cols-1 gap-4 sm:grid-cols-3">
                                <div className="space-y-2">
                                    <Label>First Name</Label>
                                    <Input
                                        name="first_name"
                                        value={form.first_name}
                                        onChange={handleChange}
                                        required
                                    />
                                </div>

                                <div className="space-y-2">
                                    <Label>Middle Name</Label>
                                    <Input
                                        name="middle_name"
                                        value={form.middle_name}
                                        onChange={handleChange}
                                    />
                                </div>

                                <div className="space-y-2">
                                    <Label>Last Name</Label>
                                    <Input
                                        name="last_name"
                                        value={form.last_name}
                                        onChange={handleChange}
                                        required
                                    />
                                </div>
                            </div>

                            <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div className="space-y-2">
                                    <Label>Birth Date</Label>
                                    <Input
                                        name="birth_date"
                                        type="date"
                                        value={form.birth_date}
                                        onChange={handleChange}
                                        required
                                    />
                                </div>

                                <div className="space-y-2">
                                    <Label>Sex</Label>
                                    <select
                                        name="sex"
                                        value={form.sex}
                                        onChange={handleChange}
                                        required
                                        className="h-10 w-full rounded-md border bg-background px-3"
                                    >
                                        <option value="">
                                            Select sex
                                        </option>
                                        <option value="MALE">Male</option>
                                        <option value="FEMALE">Female</option>
                                    </select>
                                </div>
                            </div>

                            <div className="space-y-2">
                                <Label>Email</Label>
                                <Input
                                    name="email"
                                    type="email"
                                    value={form.email}
                                    onChange={handleChange}
                                />
                            </div>

                            <div className="space-y-2">
                                <Label>Contact Number</Label>
                                <Input
                                    name="contact_number"
                                    value={form.contact_number}
                                    onChange={handleChange}
                                />
                            </div>

                            <div className="space-y-2">
                                <Label>Address</Label>
                                <textarea
                                    name="address"
                                    value={form.address}
                                    onChange={handleChange}
                                    required
                                    className="min-h-20 w-full rounded-md border bg-background p-3 text-sm"
                                />
                            </div>

                            <div className="space-y-2">
                                <Label>Status</Label>
                                <select
                                    name="status"
                                    value={form.status}
                                    onChange={handleChange}
                                    required
                                    className="h-10 w-full rounded-md border bg-background px-3"
                                >
                                    <option value="Active">Active</option>
                                    <option value="Dropped">Dropped</option>
                                    <option value="Offsem">Off-sem</option>
                                </select>
                            </div>

                            <DialogFooter>
                                <Button
                                    type="button"
                                    variant="outline"
                                    onClick={() => setDialogOpen(false)}
                                >
                                    Cancel
                                </Button>

                                <Button
                                    type="submit"
                                    disabled={saving}
                                >
                                    {saving
                                        ? 'Saving...'
                                        : editingStudent
                                            ? 'Update Student'
                                            : 'Save Student'}
                                </Button>
                            </DialogFooter>
                        </form>
                    </DialogContent>
                </Dialog>
            </div>
        </>
    );
}

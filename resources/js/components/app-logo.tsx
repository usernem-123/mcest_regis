import { GraduationCap } from 'lucide-react';

export default function AppLogo() {
    return (
        <>
            <div className="flex size-9 items-center justify-center rounded-md bg-sidebar-primary text-sidebar-primary-foreground">
                <GraduationCap className="size-6" />
            </div>

            <div className="ml-1 grid flex-1 text-left text-sm">
                <span className="font-semibold leading-tight">
                    MCEST REGISTRAR
                </span>
                <span className="text-xs text-muted-foreground">
                    Management System
                </span>
            </div>
        </>
    );
}
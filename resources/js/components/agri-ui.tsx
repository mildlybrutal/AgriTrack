import { Link, router } from '@inertiajs/react';
import type { UrlMethodPair } from '@inertiajs/core';
import { type FormEvent, type ReactNode, useState } from 'react';

type LinkItem = {
    url: string | null;
    label: string;
    active: boolean;
};

export function PageHeader({
    title,
    breadcrumb,
    action,
}: {
    title: string;
    breadcrumb: string;
    action?: ReactNode;
}) {
    return (
        <div className="mb-6 flex flex-col justify-between gap-4 md:flex-row md:items-end">
            <div>
                <p className="text-sm text-muted-foreground">{breadcrumb}</p>
                <h1 className="text-2xl font-bold tracking-normal text-foreground">
                    {title}
                </h1>
            </div>
            {action}
        </div>
    );
}

type Href = string | UrlMethodPair;

export function PrimaryLink({ href, children }: { href: Href; children: ReactNode }) {
    return (
        <Link
            href={href}
            className="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground hover:bg-[#1b4332]"
        >
            {children}
        </Link>
    );
}

export function PrimaryButton({
    children,
    disabled,
}: {
    children: ReactNode;
    disabled?: boolean;
}) {
    return (
        <button
            type="submit"
            disabled={disabled}
            className="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground hover:bg-[#1b4332] disabled:cursor-not-allowed disabled:opacity-60"
        >
            {children}
        </button>
    );
}

export function Card({ children, className = '' }: { children: ReactNode; className?: string }) {
    return (
        <div className={`rounded-lg border border-border bg-card shadow-sm ${className}`}>
            {children}
        </div>
    );
}

export function StatCard({
    label,
    value,
    icon,
}: {
    label: string;
    value: string | number;
    icon: ReactNode;
}) {
    return (
        <Card className="p-5">
            <div className="mb-4 flex size-10 items-center justify-center rounded-full bg-[#fdf3d0] text-[#92400e]">
                {icon}
            </div>
            <div className="text-3xl font-bold">{value}</div>
            <div className="mt-1 text-sm text-muted-foreground">{label}</div>
        </Card>
    );
}

export function StatusBadge({ status }: { status: string }) {
    const classes: Record<string, string> = {
        pending: 'bg-[#fef3c7] text-[#92400e]',
        under_review: 'bg-[#dbeafe] text-[#1e40af]',
        approved: 'bg-[#dcfce7] text-[#166534]',
        rejected: 'bg-[#fee2e2] text-[#991b1b]',
        disbursed: 'bg-[#ede9fe] text-[#4c1d95]',
    };

    return (
        <span className={`rounded-full px-2.5 py-1 text-xs font-semibold ${classes[status] ?? 'bg-muted text-muted-foreground'}`}>
            {status.replace('_', ' ')}
        </span>
    );
}

export function EmptyState({ message, action }: { message?: string; action?: ReactNode }) {
    return (
        <div className="flex flex-col items-center justify-center gap-3 rounded-lg border border-dashed border-border bg-card p-10 text-center">
            <div className="text-sm font-semibold">{message ?? 'No records found'}</div>
            {action}
        </div>
    );
}

export function Pagination({ links }: { links: LinkItem[] }) {
    return (
        <div className="mt-4 flex flex-wrap gap-2">
            {links.map((link, index) => (
                <Link
                    key={`${link.label}-${index}`}
                    href={link.url ?? '#'}
                    preserveScroll
                    className={`rounded-md border px-3 py-1.5 text-sm ${link.active ? 'border-primary bg-primary text-white' : 'border-border bg-card text-foreground'} ${link.url ? '' : 'pointer-events-none opacity-40'}`}
                    dangerouslySetInnerHTML={{ __html: link.label }}
                />
            ))}
        </div>
    );
}

export function Field({
    label,
    error,
    children,
}: {
    label: string;
    error?: string;
    children: ReactNode;
}) {
    return (
        <label className="grid gap-1.5 text-sm font-medium">
            <span>{label}</span>
            {children}
            {error ? <span className="text-xs font-medium text-destructive">{error}</span> : null}
        </label>
    );
}

export function inputClass(): string {
    return 'min-h-10 rounded-md border border-input bg-card px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring';
}

export function ConfirmDelete({
    url,
    label = 'Delete',
}: {
    url: string;
    label?: string;
}) {
    const [open, setOpen] = useState(false);

    function destroy(event: FormEvent) {
        event.preventDefault();
        router.delete(url, { preserveScroll: true, onSuccess: () => setOpen(false) });
    }

    return (
        <>
            <button
                type="button"
                onClick={() => setOpen(true)}
                className="rounded-md border border-destructive px-3 py-1.5 text-sm font-semibold text-destructive hover:bg-destructive hover:text-white"
            >
                {label}
            </button>
            {open ? (
                <div className="fixed inset-0 z-50 grid place-items-center bg-black/40 p-4">
                    <form onSubmit={destroy} className="w-full max-w-sm rounded-lg border border-border bg-card p-5 shadow-lg">
                        <h2 className="text-lg font-bold">Confirm deletion</h2>
                        <p className="mt-2 text-sm text-muted-foreground">
                            This record will be soft deleted and hidden from active views.
                        </p>
                        <div className="mt-5 flex justify-end gap-2">
                            <button type="button" onClick={() => setOpen(false)} className="rounded-md border border-border px-3 py-2 text-sm font-semibold">
                                Cancel
                            </button>
                            <button type="submit" className="rounded-md bg-destructive px-3 py-2 text-sm font-semibold text-white">
                                Delete
                            </button>
                        </div>
                    </form>
                </div>
            ) : null}
        </>
    );
}

import { Head, Link, useForm } from '@inertiajs/react';
import { FormEvent } from 'react';
import { Card, ConfirmDelete, EmptyState, Field, inputClass, PageHeader, Pagination, PrimaryButton, PrimaryLink } from '@/components/agri-ui';
import schemes from '@/routes/schemes';

type Scheme = { id: number; scheme_code: string; name: string; department: string; benefit_type: string; is_active: boolean; scheme_applications_count: number };
type Page<T> = { data: T[]; links: { url: string | null; label: string; active: boolean }[] };

export default function SchemesIndex({ schemes: schemePage, filters }: { schemes: Page<Scheme>; filters: Record<string, string> }) {
    const form = useForm({ search: filters.search ?? '' });
    function submit(event: FormEvent) { event.preventDefault(); form.get(schemes.index.url(), { preserveState: true }); }
    return (
        <>
            <Head title="Schemes" />
            <div className="p-6 md:p-8">
                <PageHeader title="Schemes" breadcrumb="AgriTrack / Schemes" action={<PrimaryLink href={schemes.create()}>Add scheme</PrimaryLink>} />
                <Card className="mb-4 p-4"><form onSubmit={submit} className="flex gap-3"><Field label="Search"><input className={inputClass()} value={form.data.search} onChange={(e) => form.setData('search', e.target.value)} /></Field><div className="flex items-end"><PrimaryButton disabled={form.processing}>Filter</PrimaryButton></div></form></Card>
                {schemePage.data.length ? <Card className="overflow-hidden"><table className="w-full text-left text-sm"><thead className="bg-muted"><tr><th className="px-5 py-3">Code</th><th className="px-5 py-3">Name</th><th className="px-5 py-3">Department</th><th className="px-5 py-3">Benefit</th><th className="px-5 py-3">Applications</th><th className="px-5 py-3">Actions</th></tr></thead><tbody>{schemePage.data.map((scheme) => <tr key={scheme.id} className="border-t border-border hover:bg-muted/60"><td className="px-5 py-3 font-mono"><Link href={schemes.show(scheme.id)}>{scheme.scheme_code}</Link></td><td className="px-5 py-3 font-semibold">{scheme.name}</td><td className="px-5 py-3">{scheme.department}</td><td className="px-5 py-3 capitalize">{scheme.benefit_type}</td><td className="px-5 py-3">{scheme.scheme_applications_count}</td><td className="flex gap-2 px-5 py-3"><PrimaryLink href={schemes.edit(scheme.id)}>Edit</PrimaryLink><ConfirmDelete url={schemes.destroy.url(scheme.id)} /></td></tr>)}</tbody></table><div className="p-4"><Pagination links={schemePage.links} /></div></Card> : <EmptyState action={<PrimaryLink href={schemes.create()}>Add scheme</PrimaryLink>} />}
            </div>
        </>
    );
}

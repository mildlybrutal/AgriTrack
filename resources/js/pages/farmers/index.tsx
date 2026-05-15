import { Head, Link, useForm } from '@inertiajs/react';
import { FormEvent } from 'react';
import { Card, ConfirmDelete, EmptyState, Field, inputClass, PageHeader, Pagination, PrimaryButton, PrimaryLink, StatusBadge } from '@/components/agri-ui';
import farmers from '@/routes/farmers';

type Farmer = {
    id: number;
    farmer_code: string;
    full_name: string;
    address_district: string;
    category: string;
    land_parcels_count: number;
    active_applications_count: number;
};

type Page<T> = { data: T[]; links: { url: string | null; label: string; active: boolean }[] };

export default function FarmersIndex({
    farmers: farmerPage,
    filters,
}: {
    farmers: Page<Farmer>;
    filters: Record<string, string>;
}) {
    const { data, setData, get, processing } = useForm({
        search: filters.search ?? '',
        district: filters.district ?? '',
        category: filters.category ?? '',
    });

    function submit(event: FormEvent) {
        event.preventDefault();
        get(farmers.index.url(), { preserveState: true });
    }

    return (
        <>
            <Head title="Farmers" />
            <div className="p-6 md:p-8">
                <PageHeader title="Farmers" breadcrumb="AgriTrack / Farmers" action={<PrimaryLink href={farmers.create()}>Add farmer</PrimaryLink>} />
                <Card className="sticky top-0 z-10 mb-4 p-4">
                    <form onSubmit={submit} className="grid gap-3 md:grid-cols-4">
                        <Field label="Search"><input className={inputClass()} value={data.search} onChange={(e) => setData('search', e.target.value)} placeholder="Name, code, mobile" /></Field>
                        <Field label="District"><input className={inputClass()} value={data.district} onChange={(e) => setData('district', e.target.value)} /></Field>
                        <Field label="Category"><select className={inputClass()} value={data.category} onChange={(e) => setData('category', e.target.value)}><option value="">All</option><option value="general">General</option><option value="obc">OBC</option><option value="sc">SC</option><option value="st">ST</option></select></Field>
                        <div className="flex items-end"><PrimaryButton disabled={processing}>Filter</PrimaryButton></div>
                    </form>
                </Card>
                {farmerPage.data.length ? (
                    <Card className="overflow-hidden">
                        <table className="w-full text-left text-sm">
                            <thead className="sticky top-0 bg-muted">
                                <tr><th className="px-5 py-3">Farmer Code</th><th className="px-5 py-3">Name</th><th className="px-5 py-3">District</th><th className="px-5 py-3">Category</th><th className="px-5 py-3">Land Parcels</th><th className="px-5 py-3">Active Applications</th><th className="px-5 py-3">Actions</th></tr>
                            </thead>
                            <tbody>
                                {farmerPage.data.map((farmer) => (
                                    <tr key={farmer.id} className="border-t border-border hover:bg-muted/60">
                                        <td className="px-5 py-3 font-mono"><Link href={farmers.show(farmer.id)}>{farmer.farmer_code}</Link></td>
                                        <td className="px-5 py-3 font-semibold">{farmer.full_name}</td>
                                        <td className="px-5 py-3">{farmer.address_district}</td>
                                        <td className="px-5 py-3 capitalize">{farmer.category}</td>
                                        <td className="px-5 py-3">{farmer.land_parcels_count}</td>
                                        <td className="px-5 py-3">{farmer.active_applications_count}</td>
                                        <td className="flex gap-2 px-5 py-3"><PrimaryLink href={farmers.edit(farmer.id)}>Edit</PrimaryLink><ConfirmDelete url={farmers.destroy.url(farmer.id)} /></td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                        <div className="p-4"><Pagination links={farmerPage.links} /></div>
                    </Card>
                ) : <EmptyState action={<PrimaryLink href={farmers.create()}>Add farmer</PrimaryLink>} />}
            </div>
        </>
    );
}

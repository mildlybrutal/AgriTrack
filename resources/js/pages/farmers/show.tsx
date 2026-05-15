import { Head, Link } from '@inertiajs/react';
import { Card, ConfirmDelete, PageHeader, PrimaryLink, StatusBadge } from '@/components/agri-ui';
import applications from '@/routes/applications';
import farmers from '@/routes/farmers';
import landParcels from '@/routes/land-parcels';

type Farmer = {
    id: number;
    farmer_code: string;
    full_name: string;
    father_name: string;
    mobile: string;
    aadhaar_number?: string;
    address_village: string;
    address_taluka: string;
    address_district: string;
    address_state: string;
    bank_name?: string;
    bank_account_number?: string;
    bank_ifsc?: string;
    land_parcels: { id: number; survey_number: string; village: string; area_acres: string; land_type: string }[];
    scheme_applications: { id: number; application_number: string; status: string; scheme: { name: string } }[];
};

export default function FarmerShow({ farmer, photo_url }: { farmer: Farmer; photo_url: string | null }) {
    return (
        <>
            <Head title={farmer.full_name} />
            <div className="p-6 md:p-8">
                <PageHeader title={farmer.full_name} breadcrumb={`AgriTrack / Farmers / ${farmer.farmer_code}`} action={<PrimaryLink href={farmers.edit(farmer.id)}>Edit farmer</PrimaryLink>} />
                <div className="grid gap-5 xl:grid-cols-[1fr_2fr]">
                    <div className="grid gap-5">
                        <Card className="p-5">
                            <div className="mb-4 grid aspect-[4/3] place-items-center rounded-lg bg-muted">
                                {photo_url ? <img src={photo_url} alt="" className="size-full rounded-lg object-cover" /> : <span className="text-sm text-muted-foreground">No photo</span>}
                            </div>
                            <dl className="grid gap-3 text-sm">
                                <Detail label="Farmer Code" value={farmer.farmer_code} mono />
                                <Detail label="Father Name" value={farmer.father_name} />
                                <Detail label="Mobile" value={farmer.mobile} />
                                <Detail label="Aadhaar" value={farmer.aadhaar_number ?? '-'} mono />
                                <Detail label="Address" value={`${farmer.address_village}, ${farmer.address_taluka}, ${farmer.address_district}, ${farmer.address_state}`} />
                            </dl>
                        </Card>
                        <Card className="p-5">
                            <h2 className="mb-3 font-bold">Bank details</h2>
                            <Detail label="Bank" value={farmer.bank_name ?? '-'} />
                            <Detail label="Account" value={farmer.bank_account_number ?? '-'} mono />
                            <Detail label="IFSC" value={farmer.bank_ifsc ?? '-'} mono />
                        </Card>
                    </div>
                    <div className="grid gap-5">
                        <Card className="overflow-hidden">
                            <div className="flex items-center justify-between border-b border-border px-5 py-4">
                                <h2 className="font-bold">Land parcels</h2>
                                <PrimaryLink href={farmers.landParcels.create(farmer.id)}>Add parcel</PrimaryLink>
                            </div>
                            <table className="w-full text-left text-sm">
                                <tbody>{farmer.land_parcels.map((parcel) => <tr key={parcel.id} className="border-t border-border"><td className="px-5 py-3 font-mono">{parcel.survey_number}</td><td className="px-5 py-3">{parcel.village}</td><td className="px-5 py-3">{parcel.area_acres} acres</td><td className="px-5 py-3 capitalize">{parcel.land_type}</td><td className="flex gap-2 px-5 py-3"><PrimaryLink href={landParcels.edit(parcel.id)}>Edit</PrimaryLink><ConfirmDelete url={landParcels.destroy.url(parcel.id)} /></td></tr>)}</tbody>
                            </table>
                        </Card>
                        <Card className="overflow-hidden">
                            <div className="border-b border-border px-5 py-4"><h2 className="font-bold">Scheme applications</h2></div>
                            <table className="w-full text-left text-sm">
                                <tbody>{farmer.scheme_applications.map((application) => <tr key={application.id} className="border-t border-border"><td className="px-5 py-3 font-mono"><Link href={applications.show(application.id)}>{application.application_number}</Link></td><td className="px-5 py-3">{application.scheme.name}</td><td className="px-5 py-3"><StatusBadge status={application.status} /></td></tr>)}</tbody>
                            </table>
                        </Card>
                    </div>
                </div>
            </div>
        </>
    );
}

function Detail({ label, value, mono = false }: { label: string; value: string; mono?: boolean }) {
    return <div><dt className="text-muted-foreground">{label}</dt><dd className={mono ? 'font-mono' : 'font-semibold'}>{value}</dd></div>;
}

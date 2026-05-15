import { Head, useForm } from '@inertiajs/react';
import { FormEvent } from 'react';
import { Card, Field, inputClass, PageHeader, PrimaryButton } from '@/components/agri-ui';
import farmers from '@/routes/farmers';

const parcelData = { survey_number: '', subdivision: '', village: '', taluka: '', district: '', state: 'Maharashtra', area_acres: '', land_type: 'irrigated', ownership_type: 'owned', soil_type: '', water_source: '', crop_season: '', current_crop: '', remarks: '' };

export default function CreateLandParcel({ farmer }: { farmer: { id: number; full_name: string } }) {
    const form = useForm(parcelData);
    function submit(event: FormEvent) { event.preventDefault(); form.post(farmers.landParcels.store.url(farmer.id)); }
    return <LandParcelForm title={`Add land parcel for ${farmer.full_name}`} form={form} submit={submit} />;
}

export function LandParcelForm({ title, form, submit }: { title: string; form: ReturnType<typeof useForm<typeof parcelData>>; submit: (event: FormEvent) => void }) {
    return (
        <>
            <Head title={title} />
            <div className="p-6 md:p-8">
                <PageHeader title={title} breadcrumb="AgriTrack / Land Records" />
                <Card className="p-5">
                    <form onSubmit={submit} className="grid gap-4 md:grid-cols-2">
                        {['survey_number', 'subdivision', 'village', 'taluka', 'district', 'state', 'area_acres', 'soil_type', 'current_crop'].map((field) => (
                            <Field key={field} label={field.replaceAll('_', ' ')} error={form.errors[field as keyof typeof parcelData]}>
                                <input className={inputClass()} value={form.data[field as keyof typeof parcelData]} onChange={(e) => form.setData(field as keyof typeof parcelData, e.target.value)} />
                            </Field>
                        ))}
                        <Field label="Land type" error={form.errors.land_type}><select className={inputClass()} value={form.data.land_type} onChange={(e) => form.setData('land_type', e.target.value)}><option value="irrigated">Irrigated</option><option value="unirrigated">Unirrigated</option><option value="forest">Forest</option><option value="wasteland">Wasteland</option></select></Field>
                        <Field label="Ownership" error={form.errors.ownership_type}><select className={inputClass()} value={form.data.ownership_type} onChange={(e) => form.setData('ownership_type', e.target.value)}><option value="owned">Owned</option><option value="leased">Leased</option><option value="shared">Shared</option></select></Field>
                        <Field label="Water source" error={form.errors.water_source}><select className={inputClass()} value={form.data.water_source} onChange={(e) => form.setData('water_source', e.target.value)}><option value="">None</option><option value="canal">Canal</option><option value="well">Well</option><option value="borewell">Borewell</option><option value="rain_fed">Rain fed</option><option value="other">Other</option></select></Field>
                        <Field label="Crop season" error={form.errors.crop_season}><select className={inputClass()} value={form.data.crop_season} onChange={(e) => form.setData('crop_season', e.target.value)}><option value="">None</option><option value="kharif">Kharif</option><option value="rabi">Rabi</option><option value="zaid">Zaid</option><option value="perennial">Perennial</option></select></Field>
                        <Field label="Remarks" error={form.errors.remarks}><textarea className={inputClass()} value={form.data.remarks} onChange={(e) => form.setData('remarks', e.target.value)} /></Field>
                        <div className="md:col-span-2"><PrimaryButton disabled={form.processing}>{form.processing ? 'Saving...' : 'Save land parcel'}</PrimaryButton></div>
                    </form>
                </Card>
            </div>
        </>
    );
}

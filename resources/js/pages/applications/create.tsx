import { Head, useForm } from '@inertiajs/react';
import { FormEvent } from 'react';
import { Card, Field, inputClass, PageHeader, PrimaryButton } from '@/components/agri-ui';
import applications from '@/routes/applications';

type Farmer = { id: number; full_name: string; land_parcels: { id: number; survey_number: string }[] };
type Scheme = { id: number; name: string };

export default function CreateApplication({ farmers, schemes }: { farmers: Farmer[]; schemes: Scheme[] }) {
    const form = useForm({ farmer_id: '', scheme_id: '', land_parcel_id: '', applied_date: new Date().toISOString().slice(0, 10), status: 'pending', status_remarks: '', benefit_disbursed_amount: '', disbursed_date: '' });
    const selectedFarmer = farmers.find((farmer) => String(farmer.id) === String(form.data.farmer_id));
    function submit(event: FormEvent) { event.preventDefault(); form.post(applications.store.url()); }
    return <><Head title="New application" /><div className="p-6 md:p-8"><PageHeader title="New application" breadcrumb="AgriTrack / Applications" /><Card className="p-5"><form onSubmit={submit} className="grid gap-4 md:grid-cols-2"><Field label="Farmer" error={form.errors.farmer_id}><select className={inputClass()} value={form.data.farmer_id} onChange={(e) => form.setData('farmer_id', e.target.value)}><option value="">Select farmer</option>{farmers.map((farmer) => <option key={farmer.id} value={farmer.id}>{farmer.full_name}</option>)}</select></Field><Field label="Scheme" error={form.errors.scheme_id}><select className={inputClass()} value={form.data.scheme_id} onChange={(e) => form.setData('scheme_id', e.target.value)}><option value="">Select scheme</option>{schemes.map((scheme) => <option key={scheme.id} value={scheme.id}>{scheme.name}</option>)}</select></Field><Field label="Land parcel" error={form.errors.land_parcel_id}><select className={inputClass()} value={form.data.land_parcel_id} onChange={(e) => form.setData('land_parcel_id', e.target.value)}><option value="">Optional</option>{selectedFarmer?.land_parcels.map((parcel) => <option key={parcel.id} value={parcel.id}>{parcel.survey_number}</option>)}</select></Field><Field label="Applied date" error={form.errors.applied_date}><input type="date" className={inputClass()} value={form.data.applied_date} onChange={(e) => form.setData('applied_date', e.target.value)} /></Field><div className="md:col-span-2"><PrimaryButton disabled={form.processing}>{form.processing ? 'Saving...' : 'Save application'}</PrimaryButton></div></form></Card></div></>;
}

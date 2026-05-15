import { Head, useForm } from '@inertiajs/react';
import { FormEvent } from 'react';
import { Card, Field, inputClass, PageHeader, PrimaryButton } from '@/components/agri-ui';
import farmers from '@/routes/farmers';

export const initialData = {
    full_name: '', father_name: '', date_of_birth: '', gender: 'male', category: 'general', mobile: '', aadhaar_number: '', email: '',
    address_village: '', address_taluka: '', address_district: '', address_state: 'Maharashtra', address_pincode: '',
    bank_account_number: '', bank_ifsc: '', bank_name: '', is_active: true as boolean, photo: null as File | null,
};

export default function CreateFarmer() {
    const form = useForm(initialData);
    function submit(event: FormEvent) { event.preventDefault(); form.post(farmers.store.url(), { forceFormData: true }); }

    return <FarmerForm title="Add farmer" submit={submit} form={form} />;
}

export function FarmerForm({ title, submit, form }: { title: string; submit: (event: FormEvent) => void; form: ReturnType<typeof useForm<typeof initialData>> }) {
    return (
        <>
            <Head title={title} />
            <div className="p-6 md:p-8">
                <PageHeader title={title} breadcrumb="AgriTrack / Farmers" />
                <Card className="p-5">
                    <form onSubmit={submit} className="grid gap-4 md:grid-cols-2">
                        {['full_name', 'father_name', 'mobile', 'aadhaar_number', 'email', 'address_village', 'address_taluka', 'address_district', 'address_state', 'address_pincode', 'bank_account_number', 'bank_ifsc', 'bank_name'].map((field) => (
                            <Field key={field} label={field.replaceAll('_', ' ')} error={form.errors[field as keyof typeof initialData]}>
                                <input className={inputClass()} value={String(form.data[field as keyof typeof initialData] ?? '')} onChange={(e) => form.setData(field as keyof typeof initialData, e.target.value)} />
                            </Field>
                        ))}
                        <Field label="Date of birth" error={form.errors.date_of_birth}><input type="date" className={inputClass()} value={form.data.date_of_birth} onChange={(e) => form.setData('date_of_birth', e.target.value)} /></Field>
                        <Field label="Gender" error={form.errors.gender}><select className={inputClass()} value={form.data.gender} onChange={(e) => form.setData('gender', e.target.value)}><option value="male">Male</option><option value="female">Female</option><option value="other">Other</option></select></Field>
                        <Field label="Category" error={form.errors.category}><select className={inputClass()} value={form.data.category} onChange={(e) => form.setData('category', e.target.value)}><option value="general">General</option><option value="obc">OBC</option><option value="sc">SC</option><option value="st">ST</option></select></Field>
                        <Field label="Photo" error={form.errors.photo}><input type="file" className={inputClass()} onChange={(e) => form.setData('photo', e.target.files?.[0] ?? null)} /></Field>
                        <div className="md:col-span-2"><PrimaryButton disabled={form.processing}>{form.processing ? 'Saving...' : 'Save farmer'}</PrimaryButton></div>
                    </form>
                </Card>
            </div>
        </>
    );
}

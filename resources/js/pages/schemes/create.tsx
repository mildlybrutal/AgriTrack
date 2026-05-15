import { Head, useForm } from '@inertiajs/react';
import { FormEvent } from 'react';
import { Card, Field, inputClass, PageHeader, PrimaryButton } from '@/components/agri-ui';
import schemes from '@/routes/schemes';

export const schemeData = { scheme_code: '', name: '', description: '', department: '', eligibility_criteria: '', benefit_amount: '', benefit_type: 'cash', application_start_date: '', application_end_date: '', is_active: true as boolean };

export default function CreateScheme() {
    const form = useForm(schemeData);
    function submit(event: FormEvent) { event.preventDefault(); form.post(schemes.store.url()); }
    return <SchemeForm title="Add scheme" form={form} submit={submit} />;
}

export function SchemeForm({ title, form, submit }: { title: string; form: ReturnType<typeof useForm<typeof schemeData>>; submit: (event: FormEvent) => void }) {
    return (
        <>
            <Head title={title} />
            <div className="p-6 md:p-8"><PageHeader title={title} breadcrumb="AgriTrack / Schemes" /><Card className="p-5"><form onSubmit={submit} className="grid gap-4 md:grid-cols-2">
                {['scheme_code', 'name', 'department', 'benefit_amount', 'application_start_date', 'application_end_date'].map((field) => <Field key={field} label={field.replaceAll('_', ' ')} error={form.errors[field as keyof typeof schemeData]}><input type={field.includes('date') ? 'date' : 'text'} className={inputClass()} value={String(form.data[field as keyof typeof schemeData])} onChange={(e) => form.setData(field as keyof typeof schemeData, e.target.value)} /></Field>)}
                <Field label="Benefit type" error={form.errors.benefit_type}><select className={inputClass()} value={form.data.benefit_type} onChange={(e) => form.setData('benefit_type', e.target.value)}>{['cash', 'subsidy', 'insurance', 'equipment', 'training', 'other'].map((type) => <option key={type} value={type}>{type}</option>)}</select></Field>
                <Field label="Description" error={form.errors.description}><textarea className={inputClass()} value={form.data.description} onChange={(e) => form.setData('description', e.target.value)} /></Field>
                <Field label="Eligibility criteria" error={form.errors.eligibility_criteria}><textarea className={inputClass()} value={form.data.eligibility_criteria} onChange={(e) => form.setData('eligibility_criteria', e.target.value)} /></Field>
                <div className="md:col-span-2"><PrimaryButton disabled={form.processing}>{form.processing ? 'Saving...' : 'Save scheme'}</PrimaryButton></div>
            </form></Card></div>
        </>
    );
}

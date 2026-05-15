import { Head, useForm } from '@inertiajs/react';
import { FormEvent } from 'react';
import { Card, ConfirmDelete, Field, inputClass, PageHeader, PrimaryButton, StatusBadge } from '@/components/agri-ui';
import applications from '@/routes/applications';
import documents from '@/routes/documents';

type Application = { id: number; application_number: string; status: string; status_remarks?: string; farmer: { full_name: string }; scheme: { name: string }; documents: { id: number; document_type: string; file_path: string }[] };

export default function ApplicationShow({ application }: { application: Application }) {
    const statusForm = useForm({ status: application.status, status_remarks: application.status_remarks ?? '', benefit_disbursed_amount: '', disbursed_date: '' });
    const documentForm = useForm({ document_type: '', document: null as File | null });
    function updateStatus(event: FormEvent) { event.preventDefault(); statusForm.put(applications.status.update.url(application.id)); }
    function upload(event: FormEvent) { event.preventDefault(); documentForm.post(applications.documents.store.url(application.id), { forceFormData: true, onSuccess: () => documentForm.reset() }); }
    return <><Head title={application.application_number} /><div className="p-6 md:p-8"><PageHeader title={application.application_number} breadcrumb="AgriTrack / Applications" /><Card className="p-5"><div className="grid gap-3 md:grid-cols-3"><Detail label="Farmer" value={application.farmer.full_name} /><Detail label="Scheme" value={application.scheme.name} /><div><dt className="text-sm text-muted-foreground">Status</dt><dd className="mt-1"><StatusBadge status={application.status} /></dd></div></div></Card><div className="mt-5 grid gap-5 xl:grid-cols-2"><Card className="p-5"><h2 className="mb-4 font-bold">Update status</h2><form onSubmit={updateStatus} className="grid gap-4"><Field label="Status" error={statusForm.errors.status}><select className={inputClass()} value={statusForm.data.status} onChange={(e) => statusForm.setData('status', e.target.value)}>{['pending', 'under_review', 'approved', 'rejected', 'disbursed'].map((status) => <option key={status} value={status}>{status}</option>)}</select></Field><Field label="Remarks" error={statusForm.errors.status_remarks}><textarea className={inputClass()} value={statusForm.data.status_remarks} onChange={(e) => statusForm.setData('status_remarks', e.target.value)} /></Field><PrimaryButton disabled={statusForm.processing}>{statusForm.processing ? 'Updating...' : 'Update status'}</PrimaryButton></form></Card><Card className="p-5"><h2 className="mb-4 font-bold">Documents</h2><form onSubmit={upload} className="mb-5 grid gap-4"><Field label="Document type" error={documentForm.errors.document_type}><input className={inputClass()} value={documentForm.data.document_type} onChange={(e) => documentForm.setData('document_type', e.target.value)} /></Field><Field label="File" error={documentForm.errors.document}><input type="file" className={inputClass()} onChange={(e) => documentForm.setData('document', e.target.files?.[0] ?? null)} /></Field><PrimaryButton disabled={documentForm.processing}>{documentForm.processing ? 'Uploading...' : 'Upload document'}</PrimaryButton></form><div className="grid gap-2">{application.documents.map((document) => <div key={document.id} className="flex items-center justify-between rounded-md border border-border p-3 text-sm"><span>{document.document_type}</span><ConfirmDelete url={documents.destroy.url(document.id)} /></div>)}</div></Card></div></div></>;
}

function Detail({ label, value }: { label: string; value: string }) {
    return <div><dt className="text-sm text-muted-foreground">{label}</dt><dd className="font-semibold">{value}</dd></div>;
}

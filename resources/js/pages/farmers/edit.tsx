import { useForm } from '@inertiajs/react';
import { FormEvent } from 'react';
import farmers from '@/routes/farmers';
import { FarmerForm, initialData } from './create';

type Farmer = Record<string, string | number | boolean | null> & { id: number };

export default function EditFarmer({ farmer }: { farmer: Farmer }) {
    const form = useForm({
        ...initialData,
        full_name: String(farmer.full_name ?? ''),
        father_name: String(farmer.father_name ?? ''),
        date_of_birth: String(farmer.date_of_birth ?? ''),
        gender: String(farmer.gender ?? 'male'),
        category: String(farmer.category ?? 'general'),
        mobile: String(farmer.mobile ?? ''),
        aadhaar_number: String(farmer.aadhaar_number ?? ''),
        email: String(farmer.email ?? ''),
        address_village: String(farmer.address_village ?? ''),
        address_taluka: String(farmer.address_taluka ?? ''),
        address_district: String(farmer.address_district ?? ''),
        address_state: String(farmer.address_state ?? ''),
        address_pincode: String(farmer.address_pincode ?? ''),
        bank_account_number: String(farmer.bank_account_number ?? ''),
        bank_ifsc: String(farmer.bank_ifsc ?? ''),
        bank_name: String(farmer.bank_name ?? ''),
        is_active: Boolean(farmer.is_active),
    });
    function submit(event: FormEvent) {
        event.preventDefault();
        form.post(farmers.update.url(farmer.id, { query: { _method: 'PUT' } }), { forceFormData: true });
    }

    return <FarmerForm title="Edit farmer" submit={submit} form={form} />;
}

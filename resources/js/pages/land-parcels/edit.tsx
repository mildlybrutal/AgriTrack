import { useForm } from '@inertiajs/react';
import { FormEvent } from 'react';
import landParcels from '@/routes/land-parcels';
import { LandParcelForm } from './create';

type Parcel = Record<string, string | number | null> & { id: number; farmer: { full_name: string } };

export default function EditLandParcel({ landParcel }: { landParcel: Parcel }) {
    const form = useForm({
        survey_number: String(landParcel.survey_number ?? ''),
        subdivision: String(landParcel.subdivision ?? ''),
        village: String(landParcel.village ?? ''),
        taluka: String(landParcel.taluka ?? ''),
        district: String(landParcel.district ?? ''),
        state: String(landParcel.state ?? ''),
        area_acres: String(landParcel.area_acres ?? ''),
        land_type: String(landParcel.land_type ?? 'irrigated'),
        ownership_type: String(landParcel.ownership_type ?? 'owned'),
        soil_type: String(landParcel.soil_type ?? ''),
        water_source: String(landParcel.water_source ?? ''),
        crop_season: String(landParcel.crop_season ?? ''),
        current_crop: String(landParcel.current_crop ?? ''),
        remarks: String(landParcel.remarks ?? ''),
    });
    function submit(event: FormEvent) { event.preventDefault(); form.put(landParcels.update.url(landParcel.id)); }
    return <LandParcelForm title={`Edit land parcel for ${landParcel.farmer.full_name}`} form={form} submit={submit} />;
}

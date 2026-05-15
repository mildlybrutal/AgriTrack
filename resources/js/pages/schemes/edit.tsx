import { useForm } from '@inertiajs/react';
import { FormEvent } from 'react';
import schemes from '@/routes/schemes';
import { schemeData, SchemeForm } from './create';

type Scheme = Record<string, string | number | boolean | null> & { id: number };

export default function EditScheme({ scheme }: { scheme: Scheme }) {
    const form = useForm({ ...schemeData, ...Object.fromEntries(Object.keys(schemeData).map((key) => [key, String(scheme[key] ?? schemeData[key as keyof typeof schemeData])])) });
    function submit(event: FormEvent) { event.preventDefault(); form.put(schemes.update.url(scheme.id)); }
    return <SchemeForm title="Edit scheme" form={form} submit={submit} />;
}

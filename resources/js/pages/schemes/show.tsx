import { Head, Link } from '@inertiajs/react';
import { Card, PageHeader, PrimaryLink, StatusBadge } from '@/components/agri-ui';
import applications from '@/routes/applications';
import schemes from '@/routes/schemes';

type Scheme = { id: number; scheme_code: string; name: string; description: string; department: string; eligibility_criteria: string; scheme_applications: { id: number; application_number: string; status: string; farmer: { full_name: string } }[] };

export default function SchemeShow({ scheme }: { scheme: Scheme }) {
    return <><Head title={scheme.name} /><div className="p-6 md:p-8"><PageHeader title={scheme.name} breadcrumb={`AgriTrack / Schemes / ${scheme.scheme_code}`} action={<PrimaryLink href={schemes.edit(scheme.id)}>Edit scheme</PrimaryLink>} /><Card className="p-5"><p className="font-mono text-sm text-muted-foreground">{scheme.scheme_code}</p><p className="mt-3">{scheme.description}</p><p className="mt-3 text-sm text-muted-foreground">{scheme.eligibility_criteria}</p></Card><Card className="mt-5 overflow-hidden"><div className="border-b border-border px-5 py-4 font-bold">Applications</div><table className="w-full text-left text-sm"><tbody>{scheme.scheme_applications.map((application) => <tr key={application.id} className="border-t border-border"><td className="px-5 py-3 font-mono"><Link href={applications.show(application.id)}>{application.application_number}</Link></td><td className="px-5 py-3">{application.farmer.full_name}</td><td className="px-5 py-3"><StatusBadge status={application.status} /></td></tr>)}</tbody></table></Card></div></>;
}

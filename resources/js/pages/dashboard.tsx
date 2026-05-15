import { Head, Link } from '@inertiajs/react';
import { ClipboardList, FileText, LandPlot, Sprout } from 'lucide-react';
import { Card, PageHeader, StatCard, StatusBadge } from '@/components/agri-ui';
import applications from '@/routes/applications';
import farmers from '@/routes/farmers';
import schemes from '@/routes/schemes';
import { dashboard } from '@/routes';

type Application = {
    id: number;
    application_number: string;
    status: string;
    farmer: { full_name: string };
    scheme: { name: string };
};

type DashboardStats = {
    total_farmers: number;
    total_land_acres: string | number;
    total_schemes: number;
    total_applications: number;
    applications_by_status: Record<string, number>;
    farmers_by_category: Record<string, number>;
    recent_applications: Application[];
};

export default function Dashboard({ stats }: { stats: DashboardStats }) {
    return (
        <>
            <Head title="Dashboard" />
            <div className="p-6 md:p-8">
                <PageHeader title="Dashboard" breadcrumb="AgriTrack / Dashboard" />

                <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                    <StatCard label="Total farmers" value={stats.total_farmers} icon={<Sprout className="size-5" />} />
                    <StatCard label="Recorded acres" value={Number(stats.total_land_acres).toFixed(2)} icon={<LandPlot className="size-5" />} />
                    <StatCard label="Active schemes" value={stats.total_schemes} icon={<FileText className="size-5" />} />
                    <StatCard label="Applications" value={stats.total_applications} icon={<ClipboardList className="size-5" />} />
                </div>

                <div className="mt-6 grid gap-4 xl:grid-cols-2">
                    <ChartPanel title="Applications by status" data={stats.applications_by_status} />
                    <ChartPanel title="Farmers by category" data={stats.farmers_by_category} />
                </div>

                <Card className="mt-6 overflow-hidden">
                    <div className="border-b border-border px-5 py-4">
                        <h2 className="font-bold">Recent applications</h2>
                    </div>
                    <table className="w-full text-left text-sm">
                        <thead className="sticky top-0 bg-muted">
                            <tr>
                                <th className="px-5 py-3">Application</th>
                                <th className="px-5 py-3">Farmer</th>
                                <th className="px-5 py-3">Scheme</th>
                                <th className="px-5 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            {stats.recent_applications.map((application) => (
                                <tr key={application.id} className="border-t border-border hover:bg-muted/60">
                                    <td className="px-5 py-3 font-mono">
                                        <Link href={applications.show(application.id)}>{application.application_number}</Link>
                                    </td>
                                    <td className="px-5 py-3">{application.farmer.full_name}</td>
                                    <td className="px-5 py-3">{application.scheme.name}</td>
                                    <td className="px-5 py-3"><StatusBadge status={application.status} /></td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </Card>
            </div>
        </>
    );
}

function ChartPanel({ title, data }: { title: string; data: Record<string, number> }) {
    const max = Math.max(...Object.values(data), 1);

    return (
        <Card className="p-5">
            <h2 className="font-bold">{title}</h2>
            <div className="mt-4 grid gap-3">
                {Object.entries(data).map(([label, value]) => (
                    <div key={label} className="grid gap-1">
                        <div className="flex justify-between text-sm">
                            <span className="capitalize text-muted-foreground">{label.replace('_', ' ')}</span>
                            <span className="font-semibold">{value}</span>
                        </div>
                        <div className="h-2 rounded-full bg-muted">
                            <div className="h-2 rounded-full bg-primary" style={{ width: `${(value / max) * 100}%` }} />
                        </div>
                    </div>
                ))}
            </div>
        </Card>
    );
}

Dashboard.layout = {
    breadcrumbs: [
        {
            title: 'Dashboard',
            href: dashboard(),
        },
    ],
};

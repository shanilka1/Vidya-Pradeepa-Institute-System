import React from 'react';
import { DashboardLayout, PageHeader, StatCard, DataTable, StatusBadge, Button } from './index';

export function TemplateDemo() {
  const navItems = [
    { id: 'dashboard', label: 'Dashboard' },
    { id: 'reports', label: 'Reports' },
    { id: 'settings', label: 'Settings' },
  ];
  const rows = [
    { id: 1, name: 'John Doe', status: 'ACTIVE' },
    { id: 2, name: 'Jane Smith', status: 'PENDING' },
  ];
  const columns = [
    { key: 'name', label: 'Name' },
    { key: 'status', label: 'Status', render: (row) => <StatusBadge status={row.status} /> },
  ];
  return (
    <DashboardLayout
      portalName="Admin"
      portalOwner="RDSL Randeniya"
      navItems={navItems}
      activeNav="dashboard"
      onSelectNav={(id) => console.log('nav select', id)}
      portalSwitcher={<Button variant="outline">Switch Portal</Button>}
      apiStatus="API Connected"
    >
      <PageHeader
        title="Dashboard Overview"
        subtitle="Key metrics and recent activity"
        actions={<Button variant="primary">Add New</Button>}
      />
      <div className="vpi-stats-grid">
        <StatCard label="Students" value="1,235" hint="Increase 5% from last month" />
        <StatCard label="Teachers" value="78" hint="Stable" />
        <StatCard label="Revenue" value="$12,340" hint="Up 2%" />
      </div>
      <DataTable columns={columns} rows={rows} />
    </DashboardLayout>
  );
}

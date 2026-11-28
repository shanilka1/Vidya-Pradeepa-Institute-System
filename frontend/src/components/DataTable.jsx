export function DataTable({
  columns,
  rows,
  rowKey = 'id',
  emptyMessage = 'No records found.',
}) {
  return (
    <div className="vpi-card" style={{ padding: 0 }}>
      <div className="vpi-table-wrap">
        <table className="vpi-table">
          <thead>
            <tr>
              {columns.map((col) => (
                <th key={col.key}>{col.label}</th>
              ))}
            </tr>
          </thead>
          <tbody>
            {rows.length === 0 ? (
              <tr>
                <td
                  colSpan={columns.length}
                  style={{ textAlign: 'center', color: 'var(--vpi-muted)', padding: '24px' }}
                >
                  {emptyMessage}
                </td>
              </tr>
            ) : (
              rows.map((row, index) => (
                <tr key={row[rowKey] ?? index}>
                  {columns.map((col) => (
                    <td key={col.key}>
                      {col.render ? col.render(row) : row[col.key]}
                    </td>
                  ))}
                </tr>
              ))
            )}
          </tbody>
        </table>
      </div>
    </div>
  );
}

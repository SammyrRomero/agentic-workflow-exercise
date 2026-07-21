export default function ReportHeader({ title, generatedAt, totals, associationName }) {
  return (
    <div className="bg-light rounded p-3 mb-3 border">
      {associationName && <h5 className="text-primary mb-1">{associationName}</h5>}
      <h4 className="mb-1">{title || 'Report'}</h4>
      <small className="text-muted">Generated: {generatedAt || '—'}</small>
      {totals && (
        <div className="mt-2">
          {Object.entries(totals).map(([key, val]) => (
            <span key={key} className="badge bg-dark me-2">
              {key.replace(/_/g, ' ')}: {typeof val === 'number' ? val.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : val}
            </span>
          ))}
        </div>
      )}
    </div>
  )
}

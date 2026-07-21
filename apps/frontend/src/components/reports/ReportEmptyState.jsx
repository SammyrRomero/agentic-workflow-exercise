export default function ReportEmptyState({ message }) {
  return (
    <div className="text-center py-5" role="status">
      <p className="text-muted fs-5">{message || 'No records match the selected filters.'}</p>
    </div>
  )
}

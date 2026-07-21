import { useState } from 'react'

export default function ReportActions({ onPrint, onExportPDF, onExportExcel, disabled }) {
  const [exporting, setExporting] = useState(null)

  const handleExport = async (type, handler) => {
    setExporting(type)
    try {
      await handler()
    } catch (err) {
      console.error('Export failed:', err)
      alert('Export failed. Please try again.')
    } finally {
      setExporting(null)
    }
  }

  return (
    <div className="d-flex gap-2 mb-3 flex-wrap">
      <button
        className="btn btn-outline-secondary"
        onClick={onPrint}
        disabled={disabled}
        aria-label="Print report"
      >
        🖨️ Print
      </button>
      <button
        className="btn btn-outline-danger"
        onClick={() => handleExport('pdf', onExportPDF)}
        disabled={disabled || exporting === 'pdf'}
        aria-label="Export to PDF"
      >
        {exporting === 'pdf' ? (
          <>
            <span className="spinner-border spinner-border-sm me-1" role="status" />
            Exporting...
          </>
        ) : (
          '📄 Export PDF'
        )}
      </button>
      <button
        className="btn btn-outline-success"
        onClick={() => handleExport('excel', onExportExcel)}
        disabled={disabled || exporting === 'excel'}
        aria-label="Export to Excel"
      >
        {exporting === 'excel' ? (
          <>
            <span className="spinner-border spinner-border-sm me-1" role="status" />
            Exporting...
          </>
        ) : (
          '📊 Export Excel'
        )}
      </button>
    </div>
  )
}

import { useState, useEffect, useRef } from 'react'
import api from '../../services/api'

export default function ReportFilters({ reportType, filters, onChange, onGenerate }) {
  const [members, setMembers] = useState([])
  const prevReportTypeRef = useRef(reportType)

  useEffect(() => {
    const prev = prevReportTypeRef.current
    prevReportTypeRef.current = reportType

    if (reportType === 'benefit-history' || reportType === 'payment-history') {
      let cancelled = false
      api.get('/members', { params: { per_page: 1000 } })
        .then((res) => {
          if (!cancelled) {
            setMembers(res.data?.data?.members || [])
          }
        })
        .catch(() => {
          if (!cancelled) {
            setMembers([])
          }
        })
      return () => { cancelled = true }
    }

    if (prev === 'benefit-history' || prev === 'payment-history') {
      setMembers([])
    }
  }, [reportType])
  const handleChange = (key, value) => {
    onChange({ ...filters, [key]: value })
  }

  const currentYear = new Date().getFullYear()
  const months = Array.from({ length: 12 }, (_, i) => ({ value: i + 1, label: new Date(2024, i).toLocaleString('default', { month: 'long' }) }))

  if (!reportType) return null

  const renderMonthYear = () => (
    <>
      <div className="col-md-3">
        <label className="form-label">Month</label>
        <select className="form-select" value={filters.month || ''} onChange={(e) => handleChange('month', e.target.value)}>
          <option value="">Select month</option>
          {months.map((m) => (
            <option key={m.value} value={m.value}>{m.label}</option>
          ))}
        </select>
      </div>
      <div className="col-md-3">
        <label className="form-label">Year</label>
        <select className="form-select" value={filters.year || ''} onChange={(e) => handleChange('year', e.target.value)}>
          <option value="">Select year</option>
          {Array.from({ length: 10 }, (_, i) => currentYear - 5 + i).map((y) => (
            <option key={y} value={y}>{y}</option>
          ))}
        </select>
      </div>
    </>
  )

  const renderDateRange = () => (
    <>
      <div className="col-md-3">
        <label className="form-label">Date From</label>
        <input type="date" className="form-control" value={filters.date_from || ''} onChange={(e) => handleChange('date_from', e.target.value)} />
      </div>
      <div className="col-md-3">
        <label className="form-label">Date To</label>
        <input type="date" className="form-control" value={filters.date_to || ''} onChange={(e) => handleChange('date_to', e.target.value)} />
      </div>
    </>
  )

  const renderMemberSelect = () => (
    <div className="col-md-3">
      <label className="form-label">Member</label>
      <select className="form-select" value={filters.member_id || ''} onChange={(e) => handleChange('member_id', e.target.value)}>
        <option value="">Select member</option>
        {members.map((m) => {
          const fullName = [m.first_name, m.middle_name, m.last_name].filter(Boolean).join(' ')
          return (
            <option key={m.id} value={m.id}>{fullName} ({m.psca_number})</option>
          )
        })}
      </select>
    </div>
  )

  const renderStatus = () => (
    <div className="col-md-3">
      <label className="form-label">Status</label>
      <select className="form-select" value={filters.status || ''} onChange={(e) => handleChange('status', e.target.value)}>
        <option value="">All</option>
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
        <option value="deceased">Deceased</option>
      </select>
    </div>
  )

  const renderMemberSearch = () => (
    <div className="col-md-3">
      <label className="form-label">Search Member</label>
      <input type="text" className="form-control" placeholder="Name or PSCA number" value={filters.name || ''} onChange={(e) => handleChange('name', e.target.value)} />
    </div>
  )

  let filterContent
  switch (reportType) {
    case 'member-list':
      filterContent = (
        <>
          {renderStatus()}
          {renderMemberSearch()}
          {renderDateRange()}
        </>
      )
      break
    case 'active-members':
    case 'inactive-members':
    case 'deceased-members':
      filterContent = (
        <>
          {renderMemberSearch()}
          {renderDateRange()}
        </>
      )
      break
    case 'birthdays':
      filterContent = renderMonthYear()
      break
    case 'monthly-collection':
      filterContent = renderMonthYear()
      break
    case 'unpaid-fees':
      filterContent = renderMonthYear()
      break
    case 'summary-month':
      filterContent = (
        <div className="col-md-3">
          <label className="form-label">Year</label>
          <select className="form-select" value={filters.year || ''} onChange={(e) => handleChange('year', e.target.value)}>
            <option value="">Select year</option>
            {Array.from({ length: 10 }, (_, i) => currentYear - 5 + i).map((y) => (
              <option key={y} value={y}>{y}</option>
            ))}
          </select>
        </div>
      )
      break
    case 'summary-year':
      filterContent = null
      break
    case 'benefits-released':
      filterContent = (
        <>
          {renderDateRange()}
          {renderMemberSearch()}
        </>
      )
      break
    case 'benefits-date-range':
      filterContent = renderDateRange()
      break
    case 'benefit-history':
      filterContent = renderMemberSelect()
      break
    case 'payment-history':
      filterContent = renderMemberSelect()
      break
    case 'summary-type':
      filterContent = null
      break
    default:
      filterContent = null
  }

  if (filterContent === null && reportType !== 'summary-year') return null

  return (
    <div className="card mb-3">
      <div className="card-body">
        <div className="row g-2 align-items-end">
          {filterContent}
          <div className="col-md-auto">
            <button className="btn btn-primary mt-2" onClick={onGenerate} disabled={!reportType}>
              Generate Report
            </button>
          </div>
        </div>
      </div>
    </div>
  )
}

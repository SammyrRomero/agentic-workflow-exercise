import { useState, useCallback, useEffect, useRef } from 'react'
import { Link } from 'react-router-dom'
import PageLayout from '../components/PageLayout'
import ReportSelector from '../components/reports/ReportSelector'
import ReportHeader from '../components/reports/ReportHeader'
import ReportFilters from '../components/reports/ReportFilters'
import ReportActions from '../components/reports/ReportActions'
import ReportTable from '../components/reports/ReportTable'
import * as reportService from '../services/reportService'

const MEMBER_COLUMNS = [
  { key: 'full_name', label: 'Full Name', sortable: true },
  { key: 'psca_number', label: 'PSCA Number', sortable: true },
  { key: 'philsys_number', label: 'PhilSys #', sortable: false },
  { key: 'rrn', label: 'RRN', sortable: false },
  { key: 'status', label: 'Status', sortable: false, render: (r) => r.status ? r.status.charAt(0).toUpperCase() + r.status.slice(1) : '—' },
  { key: 'birthdate', label: 'Birth Date', sortable: false },
  { key: 'contact_number', label: 'Contact', sortable: false },
  { key: 'gender', label: 'Gender', sortable: false },
  { key: 'age', label: 'Age', sortable: false },
]

const BENEFIT_COLUMNS = [
  { key: 'member_name', label: 'Member Name', sortable: true },
  { key: 'psca_number', label: 'PSCA Number', sortable: true },
  { key: 'benefit_type', label: 'Benefit Type', sortable: true },
  { key: 'amount', label: 'Amount', sortable: true, render: (r) => r.amount ? parseFloat(r.amount).toLocaleString('en-US', { minimumFractionDigits: 2 }) : 'N/A' },
  { key: 'release_date', label: 'Release Date', sortable: true },
]

const REPORT_CONFIG = {
  'member-list': {
    title: 'Complete Member List',
    columns: [
      { key: 'full_name', label: 'Full Name', sortable: true },
      { key: 'psca_number', label: 'PSCA Number', sortable: true },
      { key: 'philsys_number', label: 'PhilSys #', sortable: false },
      { key: 'rrn', label: 'RRN', sortable: false },
      { key: 'status', label: 'Status', sortable: false, render: (r) => r.status ? r.status.charAt(0).toUpperCase() + r.status.slice(1) : '—' },
      { key: 'birthdate', label: 'Birth Date', sortable: false },
      { key: 'contact_number', label: 'Contact', sortable: false },
      { key: 'gender', label: 'Gender', sortable: false },
      { key: 'age', label: 'Age', sortable: false },
    ],
    dataKey: 'members',
    totalKeys: { total_members: 'Total Members' },
    fetchFn: (filters) => reportService.getMemberList(filters),
    exportPDF: (filters) => reportService.exportMemberList(filters, 'pdf'),
    exportExcel: (filters) => reportService.exportMemberList(filters, 'excel'),
  },
  'active-members': {
    title: 'Active Members',
    columns: MEMBER_COLUMNS,
    dataKey: 'members',
    totalKeys: { total_active_members: 'Total Active Members' },
    fetchFn: (filters) => reportService.getActiveMembers(filters),
    exportPDF: (filters) => reportService.exportMemberList({ ...filters, status: 'active' }, 'pdf'),
    exportExcel: (filters) => reportService.exportMemberList({ ...filters, status: 'active' }, 'excel'),
  },
  'inactive-members': {
    title: 'Inactive Members',
    columns: MEMBER_COLUMNS,
    dataKey: 'members',
    totalKeys: { total_inactive_members: 'Total Inactive Members' },
    fetchFn: (filters) => reportService.getInactiveMembers(filters),
    exportPDF: (filters) => reportService.exportMemberList({ ...filters, status: 'inactive' }, 'pdf'),
    exportExcel: (filters) => reportService.exportMemberList({ ...filters, status: 'inactive' }, 'excel'),
  },
  'deceased-members': {
    title: 'Deceased Members',
    columns: MEMBER_COLUMNS,
    dataKey: 'members',
    totalKeys: { total_deceased_members: 'Total Deceased Members' },
    fetchFn: (filters) => reportService.getDeceasedMembers(filters),
    exportPDF: (filters) => reportService.exportMemberList({ ...filters, status: 'deceased' }, 'pdf'),
    exportExcel: (filters) => reportService.exportMemberList({ ...filters, status: 'deceased' }, 'excel'),
  },
  birthdays: {
    title: 'Members with Birthdays',
    columns: [
      { key: 'full_name', label: 'Full Name', sortable: true },
      { key: 'psca_number', label: 'PSCA Number', sortable: true },
      { key: 'birthdate', label: 'Birth Date', sortable: true },
      { key: 'contact_number', label: 'Contact', sortable: false },
    ],
    dataKey: 'members',
    totalKeys: { total_members: 'Total Members' },
    fetchFn: (filters) => reportService.getBirthdaysByMonth(filters),
    exportPDF: (filters) => reportService.exportBirthdaysByMonth(filters, 'pdf'),
    exportExcel: (filters) => reportService.exportBirthdaysByMonth(filters, 'excel'),
  },
  'monthly-collection': {
    title: 'Monthly Membership Fee Collection',
    columns: [
      { key: 'member_name', label: 'Member Name', sortable: true },
      { key: 'psca_number', label: 'PSCA Number', sortable: true },
      { key: 'amount', label: 'Amount', sortable: true, render: (r) => r.amount ? parseFloat(r.amount).toLocaleString('en-US', { minimumFractionDigits: 2 }) : '—' },
      { key: 'receipt_number', label: 'Receipt No.', sortable: false },
      { key: 'recorded_at', label: 'Date', sortable: false },
    ],
    dataKey: 'payments',
    totalKeys: { total_collected: 'Total Collected' },
    fetchFn: (filters) => reportService.getMonthlyCollection(filters),
    exportPDF: (filters) => reportService.exportMonthlyCollection(filters, 'pdf'),
    exportExcel: (filters) => reportService.exportMonthlyCollection(filters, 'excel'),
  },
  'payment-history': {
    title: 'Payment History by Member',
    columns: [
      { key: 'payment_month', label: 'Month/Year', sortable: true, render: (r) => `${r.payment_month}/${r.payment_year}` },
      { key: 'amount', label: 'Amount', sortable: true, render: (r) => r.amount ? parseFloat(r.amount).toLocaleString('en-US', { minimumFractionDigits: 2 }) : '—' },
      { key: 'receipt_number', label: 'Receipt No.', sortable: false },
      { key: 'recorded_at', label: 'Date Recorded', sortable: false },
    ],
    dataKey: 'payments',
    totalKeys: { total_paid: 'Total Paid' },
    fetchFn: (filters) => reportService.getPaymentHistory(filters.member_id, filters),
    exportPDF: (filters) => reportService.exportPaymentHistory(filters.member_id, filters, 'pdf'),
    exportExcel: (filters) => reportService.exportPaymentHistory(filters.member_id, filters, 'excel'),
  },
  'unpaid-fees': {
    title: 'Unpaid Membership Fees',
    columns: [
      { key: 'full_name', label: 'Full Name', sortable: true },
      { key: 'psca_number', label: 'PSCA Number', sortable: true },
      { key: 'contact_number', label: 'Contact', sortable: false },
    ],
    dataKey: 'members',
    totalKeys: { total_unpaid: 'Total Unpaid' },
    fetchFn: (filters) => reportService.getUnpaidFees(filters),
    exportPDF: (filters) => reportService.exportUnpaidFees(filters, 'pdf'),
    exportExcel: (filters) => reportService.exportUnpaidFees(filters, 'excel'),
  },
  'summary-month': {
    title: 'Collection Summary by Month',
    columns: [
      { key: 'month_name', label: 'Month', sortable: false },
      { key: 'total', label: 'Total Collected', sortable: false, render: (r) => parseFloat(r.total).toLocaleString('en-US', { minimumFractionDigits: 2 }) },
    ],
    dataKey: 'months',
    totalKeys: { grand_total: 'Grand Total' },
    fetchFn: (filters) => reportService.getCollectionSummaryByMonth(filters),
    exportPDF: (filters) => reportService.exportSummaryMonth(filters, 'pdf'),
    exportExcel: (filters) => reportService.exportSummaryMonth(filters, 'excel'),
  },
  'summary-year': {
    title: 'Collection Summary by Year',
    columns: [
      { key: 'year', label: 'Year', sortable: false },
      { key: 'total', label: 'Total Collected', sortable: false, render: (r) => parseFloat(r.total).toLocaleString('en-US', { minimumFractionDigits: 2 }) },
    ],
    dataKey: 'years',
    totalKeys: { grand_total: 'Grand Total' },
    fetchFn: () => reportService.getCollectionSummaryByYear(),
    exportPDF: () => reportService.exportSummaryYear({}, 'pdf'),
    exportExcel: () => reportService.exportSummaryYear({}, 'excel'),
  },
  'benefits-released': {
    title: 'Benefits Released',
    columns: [
      { key: 'member_name', label: 'Member Name', sortable: true },
      { key: 'psca_number', label: 'PSCA Number', sortable: true },
      { key: 'benefit_type', label: 'Benefit Type', sortable: true },
      { key: 'amount', label: 'Amount', sortable: true, render: (r) => r.amount ? parseFloat(r.amount).toLocaleString('en-US', { minimumFractionDigits: 2 }) : 'N/A' },
      { key: 'release_date', label: 'Release Date', sortable: true },
    ],
    dataKey: 'benefits',
    totalKeys: { total_benefits_released: 'Total Benefits Released' },
    fetchFn: (filters) => reportService.getBenefitsReleased(filters),
    exportPDF: (filters) => reportService.exportBenefitsReleased(filters, 'pdf'),
    exportExcel: (filters) => reportService.exportBenefitsReleased(filters, 'excel'),
  },
  'benefit-history': {
    title: 'Benefits History by Member',
    columns: [
      { key: 'benefit_type', label: 'Benefit Type', sortable: true },
      { key: 'amount', label: 'Amount', sortable: true, render: (r) => r.amount ? parseFloat(r.amount).toLocaleString('en-US', { minimumFractionDigits: 2 }) : 'N/A' },
      { key: 'release_date', label: 'Release Date', sortable: true },
      { key: 'remarks', label: 'Remarks', sortable: false },
    ],
    dataKey: 'benefits',
    totalKeys: { total_benefits_received: 'Total Benefits Received' },
    fetchFn: (filters) => reportService.getBenefitHistory(filters.member_id, filters),
    exportPDF: (filters) => reportService.exportBenefitHistory(filters.member_id, filters, 'pdf'),
    exportExcel: (filters) => reportService.exportBenefitHistory(filters.member_id, filters, 'excel'),
  },
  'summary-type': {
    title: 'Benefits Summary by Benefit Type',
    columns: [
      { key: 'benefit_type', label: 'Benefit Type', sortable: false },
      { key: 'count', label: 'Count', sortable: false },
      { key: 'total', label: 'Total Amount', sortable: false, render: (r) => parseFloat(r.total).toLocaleString('en-US', { minimumFractionDigits: 2 }) },
    ],
    dataKey: 'types',
    totalKeys: { grand_total_amount: 'Grand Total Amount', grand_total_count: 'Total Distributions' },
    fetchFn: () => reportService.getBenefitsSummaryByType(),
    exportPDF: () => reportService.exportBenefitsSummaryByType({}, 'pdf'),
    exportExcel: () => reportService.exportBenefitsSummaryByType({}, 'excel'),
  },
  'benefits-date-range': {
    title: 'Benefits Released by Date Range',
    columns: BENEFIT_COLUMNS,
    dataKey: 'benefits',
    totalKeys: { total_benefits_released: 'Total Benefits Released' },
    fetchFn: (filters) => reportService.getBenefitsByDateRange(filters),
    exportPDF: (filters) => reportService.exportBenefitsByDateRange(filters, 'pdf'),
    exportExcel: (filters) => reportService.exportBenefitsByDateRange(filters, 'excel'),
  },
}

export default function ReportsPage() {
  const [reportType, setReportType] = useState('')
  const [filters, setFilters] = useState({})
  const [data, setData] = useState(null)
  const [pagination, setPagination] = useState(null)
  const [reportMeta, setReportMeta] = useState(null)
  const [loading, setLoading] = useState(false)
  const [error, setError] = useState(null)
  const [sortBy, setSortBy] = useState('')
  const [sortOrder, setSortOrder] = useState('asc')
  const [associationName, setAssociationName] = useState(null)
  const initialized = useRef(false)

  const config = REPORT_CONFIG[reportType]

  const fetchData = useCallback(async (page = 1) => {
    if (!config?.fetchFn) return

    setLoading(true)
    setError(null)

    try {
      const queryFilters = { ...filters, sort_by: sortBy || undefined, sort_order: sortOrder, page, per_page: 25 }
      const res = await config.fetchFn(queryFilters)
      const result = res.data.data
      setData(result[config.dataKey] || [])
      setPagination(result.pagination || null)
      setAssociationName(result.association_name || null)
      setReportMeta({
        member_name: result.member_name || null,
        psca_number: result.psca_number || null,
      })
    } catch (err) {
      console.error('Report fetch error:', err)
      setError(err.response?.data?.error || err.message || 'Failed to load report')
      setData([])
      setPagination(null)
      setReportMeta(null)
    } finally {
      setLoading(false)
    }
  }, [config, filters, sortBy, sortOrder])

  useEffect(() => {
    if (!initialized.current) {
      initialized.current = true
    }
  }, [])

  const handleReportChange = (value) => {
    setReportType(value)
    setData(null)
    setPagination(null)
    setReportMeta(null)
    setAssociationName(null)
    setError(null)
    setFilters({})
    setSortBy('')
    setSortOrder('asc')
  }

  const handleGenerate = () => {
    fetchData(1)
  }

  const handleSort = (key, order) => {
    setSortBy(key)
    setSortOrder(order)
  }

  const handlePageChange = (page) => {
    fetchData(page)
  }

  const handlePrint = () => {
    window.print()
  }

  const handleExportPDF = async () => {
    if (config?.exportPDF) {
      await config.exportPDF(filters)
    }
  }

  const handleExportExcel = async () => {
    if (config?.exportExcel) {
      await config.exportExcel(filters)
    }
  }

  const totals = data && config?.totalKeys
    ? Object.fromEntries(
        Object.entries(config.totalKeys).map(([key]) => [key, pagination?.total ?? data.length]),
      )
    : null

  const generatedAt = data ? new Date().toLocaleString() : null

  return (
    <PageLayout>
      <div className="page-head-row">
        <h2>Reports</h2>
        <Link to="/dashboard" className="back-link">
          Back to Dashboard
        </Link>
      </div>

      <div className="panel" style={{ marginBottom: 16 }}>
        <ReportSelector value={reportType} onChange={handleReportChange} />
      </div>

      {reportType && config && (
        <>
          <ReportActions
            onPrint={handlePrint}
            onExportPDF={handleExportPDF}
            onExportExcel={handleExportExcel}
            disabled={!data || data.length === 0 || loading}
          />

          <ReportFilters
            reportType={reportType}
            filters={filters}
            onChange={setFilters}
            onGenerate={handleGenerate}
          />

          <ReportHeader
            title={config.title}
            generatedAt={generatedAt}
            totals={data && data.length > 0 ? totals : null}
            associationName={associationName}
          />

          {reportMeta?.member_name && (
            <div className="panel" style={{ padding: '12px 16px', marginBottom: 12 }}>
              <strong>Selected Member:</strong> {reportMeta.member_name}
              {reportMeta.psca_number ? <span style={{ color: 'var(--muted)', marginLeft: 8 }}>({reportMeta.psca_number})</span> : null}
            </div>
          )}

          {error && (
            <div className="alert alert-danger">{error}</div>
          )}

          <ReportTable
            columns={config.columns}
            data={data || []}
            pagination={pagination}
            sortBy={sortBy}
            sortOrder={sortOrder}
            onSort={handleSort}
            onPageChange={pagination ? handlePageChange : undefined}
            loading={loading}
          />
        </>
      )}

      {!reportType && (
        <div className="panel" style={{ textAlign: 'center', padding: '40px 20px' }}>
          <p style={{ color: 'var(--muted)', margin: 0 }}>Select a report type from the dropdown above to get started.</p>
        </div>
      )}
    </PageLayout>
  )
}

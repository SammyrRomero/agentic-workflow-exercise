import { useState, useCallback } from 'react'
import { Link } from 'react-router-dom'
import PageLayout from '../components/PageLayout'
import MemberList from '../components/members/MemberList'
import MemberSearchBar from '../components/members/MemberSearchBar'
import Pagination from '../components/Pagination'
import { getMembers, deleteMember } from '../services/memberService'

const SORT_OPTIONS = [
  { value: 'date_registered-desc', label: 'Date Registered (newest)' },
  { value: 'date_registered-asc', label: 'Date Registered (oldest)' },
  { value: 'name-asc', label: 'Name (A-Z)' },
  { value: 'name-desc', label: 'Name (Z-A)' },
  { value: 'psca_number-asc', label: 'PSCA Number (A-Z)' },
  { value: 'psca_number-desc', label: 'PSCA Number (Z-A)' },
]

export default function MembersPage() {
  const [members, setMembers] = useState([])
  const [pagination, setPagination] = useState(null)
  const [loading, setLoading] = useState(true)
  const [page, setPage] = useState(1)
  const [search, setSearch] = useState('')
  const [sortOption, setSortOption] = useState('date_registered-desc')

  const fetchMembers = useCallback(async (p, q, s) => {
    setLoading(true)
    try {
      const params = { page: p ?? page, per_page: 15 }
      if (q ?? search) params.search = q ?? search
      const [sortBy, sortOrder] = (s ?? sortOption).split('-')
      if (sortBy && sortOrder) {
        params.sort_by = sortBy
        params.sort_order = sortOrder
      }
      const response = await getMembers(params)
      setMembers(response.data.data.members)
      setPagination(response.data.data.pagination)
    } catch {
      setMembers([])
      setPagination(null)
    } finally {
      setLoading(false)
    }
  }, [page, search, sortOption])

  const [initialized, setInitialized] = useState(false)
  if (!initialized) {
    setInitialized(true)
    fetchMembers(1, '')
  }

  const handleSearch = (term) => {
    setSearch(term)
    setPage(1)
    fetchMembers(1, term, sortOption)
  }

  const handleSortChange = (value) => {
    setSortOption(value)
    setPage(1)
    fetchMembers(1, search, value)
  }

  const handlePageChange = (newPage) => {
    setPage(newPage)
    fetchMembers(newPage, search, sortOption)
  }

  const handleDelete = async (member) => {
    if (!window.confirm(`Delete member "${member.psca_number}"? This action can be undone.`)) return
    try {
      await deleteMember(member.id)
      fetchMembers(page, search, sortOption)
    } catch {
      alert('Failed to delete member.')
    }
  }

  return (
    <PageLayout>
      <div className="page-head-row">
        <h2>Members</h2>
        <div className="d-flex gap-2">
          <Link to="/dashboard" className="back-link">
            Back to Dashboard
          </Link>
          <Link to="/members/create" className="btn-primary" style={{ padding: '8px 20px', fontSize: 13 }}>
            Add Member
          </Link>
        </div>
      </div>

      <div className="panel">
        <div className="row mb-3">
          <div className="col-md-8">
            <MemberSearchBar onSearch={handleSearch} />
          </div>
          <div className="col-md-4">
            <select
              className="form-select"
              aria-label="Sort members"
              value={sortOption}
              onChange={(e) => handleSortChange(e.target.value)}
            >
              {SORT_OPTIONS.map((opt) => (
                <option key={opt.value} value={opt.value}>{opt.label}</option>
              ))}
            </select>
          </div>
        </div>
        <MemberList
          members={members}
          loading={loading}
          onDelete={handleDelete}
        />
        {pagination && (
          <div className="mt-3">
            <Pagination
              currentPage={pagination.current_page}
              lastPage={pagination.last_page}
              total={pagination.total}
              onPageChange={handlePageChange}
            />
          </div>
        )}
      </div>
    </PageLayout>
  )
}

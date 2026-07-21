import { useState, useEffect } from 'react'
import { useParams, useNavigate } from 'react-router-dom'
import PageLayout from '../components/PageLayout'
import MemberProfile from '../components/members/MemberProfile'
import MemberBenefits from '../components/benefits/MemberBenefits'
import { getMember, deleteMember, restoreMember } from '../services/memberService'

export default function MemberProfilePage() {
  const { id } = useParams()
  const navigate = useNavigate()
  const [member, setMember] = useState(null)
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState(null)
  const [activeTab, setActiveTab] = useState('profile')

  useEffect(() => {
    const fetchMember = async () => {
      try {
        const response = await getMember(id)
        setMember(response.data.data.member)
      } catch {
        setError('Member not found.')
      } finally {
        setLoading(false)
      }
    }
    fetchMember()
  }, [id])

  const handleDelete = async (m) => {
    if (!window.confirm(`Delete member "${m.psca_number}"? This action can be undone.`)) return
    try {
      await deleteMember(id)
      navigate('/members')
    } catch {
      alert('Failed to delete member.')
    }
  }

  const handleRestore = async (memberId) => {
    try {
      const response = await restoreMember(memberId)
      setMember(response.data.data.member)
    } catch {
      alert('Failed to restore member.')
    }
  }

  if (loading) {
    return (
      <PageLayout>
        <div className="loading-state">
          <div className="spinner" role="status"></div>
        </div>
      </PageLayout>
    )
  }

  if (error) {
    return (
      <PageLayout>
        <div className="alert alert-danger">{error}</div>
      </PageLayout>
    )
  }

  const tabs = [
    { key: 'profile', label: 'Profile' },
    { key: 'benefits', label: 'Benefits' },
  ]

  return (
    <PageLayout>
      <ul className="nav nav-tabs" role="tablist">
        {tabs.map((tab) => (
          <li className="nav-item" key={tab.key} role="presentation">
            <button
              className={`nav-link${activeTab === tab.key ? ' active' : ''}`}
              onClick={() => setActiveTab(tab.key)}
              role="tab"
              aria-selected={activeTab === tab.key}
            >
              {tab.label}
            </button>
          </li>
        ))}
      </ul>

      <div className="panel">
        {activeTab === 'profile' && (
          <MemberProfile
            member={member}
            onDelete={handleDelete}
            onRestore={handleRestore}
          />
        )}
        {activeTab === 'benefits' && (
          <MemberBenefits memberId={parseInt(id, 10)} />
        )}
      </div>
    </PageLayout>
  )
}

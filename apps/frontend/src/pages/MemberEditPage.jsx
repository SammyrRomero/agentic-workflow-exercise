import { useState, useEffect } from 'react'
import { Link, useParams, useNavigate } from 'react-router-dom'
import PageLayout from '../components/PageLayout'
import MemberForm from '../components/members/MemberForm'
import { getMember, updateMember } from '../services/memberService'

export default function MemberEditPage() {
  const { id } = useParams()
  const navigate = useNavigate()
  const [member, setMember] = useState(null)
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState(null)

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

  const handleSubmit = async (formData) => {
    await updateMember(id, formData)
    navigate(`/members/${id}`)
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

  return (
    <PageLayout>
      <div className="page-head-row">
        <h2>Edit Member</h2>
        <Link to="/dashboard" className="back-link">
          Back to Dashboard
        </Link>
      </div>
      <div className="panel">
        <MemberForm
          initialData={member}
          onSubmit={handleSubmit}
          submitLabel="Update Member"
        />
      </div>
    </PageLayout>
  )
}

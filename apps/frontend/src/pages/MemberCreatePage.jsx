import { Link, useNavigate } from 'react-router-dom'
import PageLayout from '../components/PageLayout'
import MemberForm from '../components/members/MemberForm'
import { createMember } from '../services/memberService'

export default function MemberCreatePage() {
  const navigate = useNavigate()

  const handleSubmit = async (formData) => {
    await createMember(formData)
    navigate('/members')
  }

  return (
    <PageLayout>
      <div className="page-head-row">
        <h2>Register New Member</h2>
        <Link to="/dashboard" className="back-link">
          Back to Dashboard
        </Link>
      </div>
      <div className="panel">
        <MemberForm onSubmit={handleSubmit} submitLabel="Register Member" />
      </div>
    </PageLayout>
  )
}

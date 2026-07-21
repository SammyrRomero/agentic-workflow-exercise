import { useState, useEffect } from 'react'
import { getMembers } from '../../services/memberService'
import { recordPayment } from '../../services/paymentService'
import { getSettings } from '../../services/settingsService'

export default function PaymentForm({ onSuccess }) {
  const [members, setMembers] = useState([])
  const [memberId, setMemberId] = useState('')
  const [paymentMonth, setPaymentMonth] = useState(new Date().getMonth() + 1)
  const [paymentYear, setPaymentYear] = useState(new Date().getFullYear())
  const [receiptNumber, setReceiptNumber] = useState('')
  const [amount, setAmount] = useState('')
  const [errors, setErrors] = useState({})
  const [submitting, setSubmitting] = useState(false)
  const [message, setMessage] = useState(null)

  useEffect(() => {
    getMembers({ per_page: 200 }).then((res) => {
      setMembers(res.data.data.members)
    }).catch(() => {})

    getSettings().then((res) => {
      const fee = res.data.data.settings?.payment?.default_membership_fee
      if (fee && parseFloat(fee) > 0) {
        setAmount(fee)
      }
    }).catch(() => {})
  }, [])

  const validate = () => {
    const errs = {}
    if (!memberId) errs.memberId = 'Please select a member.'
    if (!paymentMonth) errs.paymentMonth = 'Month is required.'
    if (!paymentYear) errs.paymentYear = 'Year is required.'
    if (!receiptNumber.trim()) errs.receiptNumber = 'Receipt number is required.'
    if (!amount || parseFloat(amount) <= 0) errs.amount = 'Amount must be greater than 0.'
    setErrors(errs)
    return Object.keys(errs).length === 0
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    setMessage(null)
    if (!validate()) return

    setSubmitting(true)
    try {
      await recordPayment(memberId, {
        payment_month: parseInt(paymentMonth),
        payment_year: parseInt(paymentYear),
        receipt_number: receiptNumber.trim(),
        amount: parseFloat(amount),
      })
      setMessage({ type: 'success', text: 'Payment recorded successfully.' })
      setReceiptNumber('')
      setAmount('')
      if (onSuccess) onSuccess()
    } catch (err) {
      const data = err.response?.data
      if (err.response?.status === 409) {
        setMessage({ type: 'danger', text: data?.error || 'A duplicate payment already exists.' })
      } else if (data?.data) {
        const fieldErrors = Object.values(data.data).flat().join('; ')
        setMessage({ type: 'danger', text: fieldErrors || 'Validation failed.' })
      } else {
        setMessage({ type: 'danger', text: 'Failed to record payment.' })
      }
    } finally {
      setSubmitting(false)
    }
  }

  const months = Array.from({ length: 12 }, (_, i) => ({ value: i + 1, label: new Date(0, i).toLocaleString('en-US', { month: 'long' }) }))

  return (
    <form onSubmit={handleSubmit}>
      {message && (
        <div className={`alert alert-${message.type} alert-dismissible fade show`} role="alert">
          {message.text}
          <button type="button" className="btn-close" onClick={() => setMessage(null)} aria-label="Close" />
        </div>
      )}

      <div className="mb-3">
        <label htmlFor="memberId" className="form-label">Member</label>
        <select
          id="memberId"
          className={`form-select${errors.memberId ? ' is-invalid' : ''}`}
          value={memberId}
          onChange={(e) => setMemberId(e.target.value)}
        >
          <option value="">-- Select Member --</option>
          {members.map((m) => (
            <option key={m.id} value={m.id}>
              {m.member_number} - {m.first_name} {m.last_name}
            </option>
          ))}
        </select>
        {errors.memberId && <div className="invalid-feedback">{errors.memberId}</div>}
      </div>

      <div className="row mb-3">
        <div className="col">
          <label htmlFor="paymentMonth" className="form-label">Month</label>
          <select
            id="paymentMonth"
            className={`form-select${errors.paymentMonth ? ' is-invalid' : ''}`}
            value={paymentMonth}
            onChange={(e) => setPaymentMonth(e.target.value)}
          >
            {months.map((m) => (
              <option key={m.value} value={m.value}>{m.label}</option>
            ))}
          </select>
          {errors.paymentMonth && <div className="invalid-feedback">{errors.paymentMonth}</div>}
        </div>
        <div className="col">
          <label htmlFor="paymentYear" className="form-label">Year</label>
          <input
            id="paymentYear"
            type="number"
            className={`form-control${errors.paymentYear ? ' is-invalid' : ''}`}
            value={paymentYear}
            onChange={(e) => setPaymentYear(e.target.value)}
            min={2000}
            max={2100}
          />
          {errors.paymentYear && <div className="invalid-feedback">{errors.paymentYear}</div>}
        </div>
      </div>

      <div className="mb-3">
        <label htmlFor="receiptNumber" className="form-label">Receipt Number</label>
        <input
          id="receiptNumber"
          type="text"
          className={`form-control${errors.receiptNumber ? ' is-invalid' : ''}`}
          value={receiptNumber}
          onChange={(e) => setReceiptNumber(e.target.value)}
        />
        {errors.receiptNumber && <div className="invalid-feedback">{errors.receiptNumber}</div>}
      </div>

      <div className="mb-3">
        <label htmlFor="amount" className="form-label">Amount</label>
        <div className="input-group">
          <span className="input-group-text">&#x20B1;</span>
          <input
            id="amount"
            type="number"
            step="0.01"
            min="0.01"
            className={`form-control${errors.amount ? ' is-invalid' : ''}`}
            value={amount}
            onChange={(e) => setAmount(e.target.value)}
          />
          {errors.amount && <div className="invalid-feedback">{errors.amount}</div>}
        </div>
      </div>

      <button type="submit" className="btn btn-primary" disabled={submitting}>
        {submitting ? (
          <>
            <span className="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true" />
            Recording...
          </>
        ) : (
          'Record Payment'
        )}
      </button>
    </form>
  )
}

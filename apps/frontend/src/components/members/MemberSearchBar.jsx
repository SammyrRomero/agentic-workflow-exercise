import { useState, useEffect, useRef } from 'react'

export default function MemberSearchBar({ onSearch }) {
  const [term, setTerm] = useState('')
  const timerRef = useRef(null)

  useEffect(() => {
    return () => {
      if (timerRef.current) clearTimeout(timerRef.current)
    }
  }, [])

  const handleChange = (e) => {
    const value = e.target.value
    setTerm(value)
    if (timerRef.current) clearTimeout(timerRef.current)
    timerRef.current = setTimeout(() => {
      onSearch(value)
    }, 300)
  }

  const handleClear = () => {
    setTerm('')
    onSearch('')
  }

  return (
    <div className="input-group">
      <input
        type="text"
        className="form-control"
        placeholder="Search by PSCA number, OSCA number, or name..."
        aria-label="Search members"
        value={term}
        onChange={handleChange}
      />
      {term && (
        <button
          className="btn btn-outline-secondary"
          type="button"
          onClick={handleClear}
          aria-label="Clear search"
        >
          &times;
        </button>
      )}
    </div>
  )
}

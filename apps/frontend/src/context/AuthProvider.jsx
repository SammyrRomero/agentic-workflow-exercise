import { useState, useCallback, useEffect } from 'react'
import { AuthContext } from './AuthContext'
import api from '../services/api'

export function AuthProvider({ children }) {
  const [user, setUser] = useState(() => {
    const stored = localStorage.getItem('auth_user')
    return stored ? JSON.parse(stored) : null
  })
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    let cancelled = false

    async function checkAuth() {
      const token = localStorage.getItem('auth_token')
      if (!token) {
        setLoading(false)
        return
      }

      try {
        const res = await api.get('/user')
        if (cancelled) return
        const userData = res.data.data
        setUser(userData)
        localStorage.setItem('auth_user', JSON.stringify(userData))
      } catch {
        if (cancelled) return
        localStorage.removeItem('auth_token')
        localStorage.removeItem('auth_user')
        setUser(null)
      } finally {
        if (!cancelled) setLoading(false)
      }
    }

    checkAuth()
    return () => { cancelled = true }
  }, [])

  const login = useCallback(async (username, password) => {
    const res = await api.post('/login', { username, password })
    const { token, user: userData } = res.data.data
    localStorage.setItem('auth_token', token)
    localStorage.setItem('auth_user', JSON.stringify(userData))
    setUser(userData)
    return userData
  }, [])

  const register = useCallback(async (data) => {
    const res = await api.post('/register', data)
    const { token, user: userData } = res.data.data
    localStorage.setItem('auth_token', token)
    localStorage.setItem('auth_user', JSON.stringify(userData))
    setUser(userData)
    return userData
  }, [])

  const logout = useCallback(async () => {
    try {
      await api.post('/logout')
    } catch {
      // ignore errors during logout
    }
    localStorage.removeItem('auth_token')
    localStorage.removeItem('auth_user')
    setUser(null)
  }, [])

  return (
    <AuthContext.Provider value={{ user, loading, login, register, logout, isAuthenticated: !!user }}>
      {children}
    </AuthContext.Provider>
  )
}

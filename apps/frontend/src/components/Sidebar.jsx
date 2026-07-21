import { NavLink } from 'react-router-dom'

const linkClass = ({ isActive }) =>
  `nav-item ${isActive ? 'active' : ''}`

export default function Sidebar({ show, onHide }) {
  return (
    <>
      {/* Offcanvas sidebar for mobile */}
      <div
        className={`offcanvas offcanvas-start d-md-none ${show ? 'show' : ''}`}
        tabIndex="-1"
        style={{ width: 250 }}
        data-bs-backdrop={show ? 'true' : 'false'}
      >
        <div className="offcanvas-header">
          <h5 className="offcanvas-title">Navigation</h5>
          <button
            type="button"
            className="btn-close"
            onClick={onHide}
            aria-label="Close"
          ></button>
        </div>
        <div className="offcanvas-body p-0">
          <NavItems onHide={onHide} />
        </div>
      </div>
      {show && (
        <div
          className="offcanvas-backdrop fade show d-md-none"
          onClick={onHide}
        ></div>
      )}

      {/* Static sidebar for desktop */}
      <div className="sidebar">
        <NavItems onHide={() => {}} />
      </div>
    </>
  )
}

function NavItems({ onHide }) {
  return (
    <nav>
      <NavLink to="/dashboard" end className={linkClass} onClick={onHide}>
        <span className="ico"></span> Dashboard
      </NavLink>
      <NavLink to="/members" end className={linkClass} onClick={onHide}>
        <span className="ico"></span> Members
      </NavLink>
      <NavLink to="/payments" end className={linkClass} onClick={onHide}>
        <span className="ico"></span> Payments
      </NavLink>
      <NavLink to="/benefits" end className={linkClass} onClick={onHide}>
        <span className="ico"></span> Benefits
      </NavLink>
      <NavLink to="/reports" end className={linkClass} onClick={onHide}>
        <span className="ico"></span> Reports
      </NavLink>
      <NavLink to="/settings" end className={linkClass} onClick={onHide}>
        <span className="ico"></span> Settings
      </NavLink>
    </nav>
  )
}

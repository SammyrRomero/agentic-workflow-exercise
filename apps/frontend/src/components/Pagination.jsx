export default function Pagination({ currentPage, lastPage, total, onPageChange }) {
  if (lastPage <= 1) return null

  const getPages = () => {
    const pages = []
    const start = Math.max(1, currentPage - 2)
    const end = Math.min(lastPage, currentPage + 2)

    if (start > 1) {
      pages.push(1)
      if (start > 2) pages.push('...')
    }

    for (let i = start; i <= end; i++) {
      pages.push(i)
    }

    if (end < lastPage) {
      if (end < lastPage - 1) pages.push('...')
      pages.push(lastPage)
    }

    return pages
  }

  return (
    <nav aria-label="Member list pagination">
      <ul className="pagination justify-content-center mb-0">
        <li className={`page-item ${currentPage === 1 ? 'disabled' : ''}`}>
          <button
            className="page-link"
            onClick={() => onPageChange(currentPage - 1)}
            aria-label="Previous page"
            disabled={currentPage === 1}
          >
            &laquo; Previous
          </button>
        </li>

        {getPages().map((page, index) =>
          page === '...' ? (
            <li key={`ellipsis-${index}`} className="page-item disabled">
              <span className="page-link">...</span>
            </li>
          ) : (
            <li
              key={page}
              className={`page-item ${page === currentPage ? 'active' : ''}`}
            >
              <button
                className="page-link"
                onClick={() => onPageChange(page)}
                aria-label={`Page ${page}`}
                aria-current={page === currentPage ? 'page' : undefined}
              >
                {page}
              </button>
            </li>
          ),
        )}

        <li className={`page-item ${currentPage === lastPage ? 'disabled' : ''}`}>
          <button
            className="page-link"
            onClick={() => onPageChange(currentPage + 1)}
            aria-label="Next page"
            disabled={currentPage === lastPage}
          >
            Next &raquo;
          </button>
        </li>
      </ul>
      <p className="text-center text-muted small mt-1 mb-0">
        Showing page {currentPage} of {lastPage} ({total} total members)
      </p>
    </nav>
  )
}

import { useState } from 'react'

export default function RecentActivityList({ title, items, renderItem, emptyMessage, total, initialLimit = 5 }) {
  const [showAll, setShowAll] = useState(false)
  const displayItems = showAll ? items : items.slice(0, initialLimit)
  const hasMore = total > initialLimit

  return (
    <div className="panel col-panel">
      <h3>{title}</h3>
      {items.length === 0 ? (
        <p style={{ textAlign: 'center', color: 'var(--muted)', fontSize: 13, padding: '20px 0', margin: 0 }}>{emptyMessage}</p>
      ) : (
        <>
          {displayItems.map((item, index) => (
            <div key={index} className="list-item">
              {renderItem(item)}
            </div>
          ))}
          {hasMore && (
            <button
              className="show-all"
              onClick={() => setShowAll(!showAll)}
            >
              {showAll ? 'Show less' : `Show all ${total}`}
            </button>
          )}
        </>
      )}
    </div>
  )
}

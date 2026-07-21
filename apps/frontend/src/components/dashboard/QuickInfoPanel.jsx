export default function QuickInfoPanel({ title, items, renderItem, emptyMessage }) {
  return (
    <>
      <h3>{title}</h3>
      {items.length === 0 ? (
        <p style={{ textAlign: 'center', color: 'var(--muted)', fontSize: 13, padding: '12px 0', margin: 0 }}>{emptyMessage}</p>
      ) : (
        <>
          {items.map((item, index) => (
            <div key={index} className="list-item">
              {renderItem(item)}
            </div>
          ))}
        </>
      )}
    </>
  )
}

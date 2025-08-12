import { useBlockProps } from '@wordpress/block-editor';

export default function Edit({ attributes, setAttributes }) {
  const blockProps = useBlockProps({
    className: 'dd-date-display'
  });

  const currentDate = new Date();
  const dateStr = currentDate.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  });

  return (
    <div {...blockProps}>
      <time dateTime={currentDate.toISOString()}>
        {dateStr}
      </time>
    </div>
  );
} 
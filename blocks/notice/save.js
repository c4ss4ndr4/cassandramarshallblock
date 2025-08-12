import { useBlockProps, RichText } from '@wordpress/block-editor';

export default function save({ attributes }) {
  const { title, message, accent, customHeadingColor, customTextColor, customBackgroundColor } = attributes;
  const blockProps = useBlockProps.save({
    className: 'dd-notice',
    style: { 
      borderLeft: `4px solid ${accent}`,
      backgroundColor: customBackgroundColor
    }
  });

  return (
    <aside {...blockProps} role="complementary" aria-labelledby={title ? 'notice-title' : undefined}>
      {title && (
        <RichText.Content 
          tagName="h3" 
          id="notice-title"
          value={title} 
          style={{ color: customHeadingColor }} 
        />
      )}
      {message && (
        <RichText.Content 
          tagName="p" 
          value={message} 
          style={{ color: customTextColor }} 
        />
      )}
    </aside>
  );
}


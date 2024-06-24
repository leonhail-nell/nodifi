import { MutableRefObject, useCallback, useState } from 'react';

export const useCopy = (htmlContent: MutableRefObject<HTMLElement | undefined>) => {
  const [isCopied, setIsCopied] = useState(false);

  const copy = useCallback(() => {
    if (htmlContent.current) {
      // Using execCommand is required for rich text.
      const range = document.createRange();
      range.selectNode(htmlContent.current);
      window.getSelection()?.addRange(range);
      document.execCommand('copy');
      window.getSelection()?.removeAllRanges();
      setIsCopied(true);
    }
  }, [htmlContent, setIsCopied]);

  return { copy, isCopied };
};

import { useCallback, useEffect, useRef } from 'react';
import { LenderResultsLogo } from '../constants';

class ContentExplorer {
  show(...params: unknown[]): unknown {
    return params;
  }
}

interface ContentExplorerConstructor {
  new (): ContentExplorer;
}

interface Box {
  ContentExplorer: ContentExplorerConstructor;
}

interface BoxWindow extends Window {
  Box: Box;
}

declare let window: BoxWindow;

interface UseContentExplorerProps {
  boxFolderId: string;
  boxToken: string | null;
  showLogo?: boolean;
  canUpload?: boolean;
}

export const useContentExplorer = ({
  boxFolderId,
  boxToken,
  showLogo = false,
  canUpload = false,
}: UseContentExplorerProps) => {
  const contentExplorerRef = useRef<ContentExplorer | null>(null);

  const loadResource = useCallback((type: string, url: string) => {
    const existing = document.head.querySelector(`${type}[href="${url}"]`);

    if (existing) return existing;

    const element = document.createElement(type);

    switch (type) {
      case 'link':
        (element as HTMLLinkElement).rel = 'stylesheet';
        (element as HTMLLinkElement).href = url;
        break;
      default:
        (element as HTMLScriptElement).src = url;
        (element as HTMLScriptElement).async = true;
    }

    document.head.appendChild(element);
    return element;
  }, []);

  useEffect(() => {
    const explorerCss = loadResource('link', 'https://cdn01.boxcdn.net/platform/elements/17.1.0/en-US/explorer.css');
    const boxCdnExplorer = loadResource(
      'script',
      'https://cdn01.boxcdn.net/platform/elements/17.1.0/en-US/explorer.js'
    );

    (boxCdnExplorer as HTMLScriptElement).onload = () => {
      if ('Box' in window) {
        contentExplorerRef.current = new window.Box.ContentExplorer();
        contentExplorerRef.current.show(boxFolderId, boxToken, {
          ...(showLogo && { logoUrl: LenderResultsLogo.nodifi }),
          container: `#boxContainer-${boxFolderId}`,
          canDownload: true,
          canDelete: true,
          canRename: true,
          canUpload: canUpload,
          canShare: false,
          canSetShareAccess: false,
        });
      }
    };

    return () => {
      if (explorerCss.parentNode) document.head.removeChild(explorerCss);
      if (boxCdnExplorer.parentNode) document.head.removeChild(boxCdnExplorer);
    };
  }, [boxFolderId, boxToken, canUpload, loadResource, showLogo]);

  return contentExplorerRef;
};

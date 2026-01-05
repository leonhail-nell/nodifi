import { Children, ReactElement, ReactNode, useCallback, useEffect } from 'react';

interface PageTitleMetaProps {
  children: ReactNode;
  showAppName?: boolean;
}

interface MetaProps {
  name: string;
  content: string;
  [key: string]: string;
}

interface TitleProps {
  children?: ReactNode;
}

export const PageTitleMeta = ({ children, showAppName = true }: PageTitleMetaProps) => {
  const isReactElement = (child: ReactNode): child is ReactElement<TitleProps | MetaProps> => {
    return child !== null && typeof child === 'object' && 'type' in child;
  };

  const constructAppTitle = useCallback(
    (title: string) => {
      if (window.appConfig.appName && showAppName) {
        return `${title} | ${window.appConfig.appName}`;
      } else {
        return title;
      }
    },
    [showAppName]
  );

  useEffect(() => {
    Children.forEach(children, (child) => {
      if (!isReactElement(child)) return;

      if (child.type === 'title') {
        const titleContent = child.props.children;
        if (typeof titleContent === 'string') {
          document.title = constructAppTitle(titleContent);
        } else if (Array.isArray(titleContent)) {
          document.title = titleContent.map((item) => (typeof item === 'string' ? item : '')).join('');
        }
      }

      if (child.type === 'meta') {
        const metaProps = child.props as MetaProps;

        const existingMeta = document.querySelector(`meta[name="${metaProps.name}"]`);

        if (existingMeta) {
          existingMeta.setAttribute('content', metaProps.content);
        } else {
          const metaTag = document.createElement('meta');
          Object.entries(metaProps).forEach(([key, value]) => {
            metaTag.setAttribute(key, value);
          });

          document.head.appendChild(metaTag);
        }
      }
    });

    return () => {
      Children.forEach(children, (child) => {
        if (!isReactElement(child)) return;

        const metaProps = child.props as MetaProps;

        if (child?.type === 'meta' && metaProps.name) {
          const meta = document.querySelector(`meta[name="${metaProps.name}"]`);

          if (meta) {
            document.head.removeChild(meta);
          }
        }
      });
    };
  }, [children, constructAppTitle]);

  return null;
};

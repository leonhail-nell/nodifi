import { BaseProvider } from '@/providers';
import { ElementType } from 'react';
import { Root, createRoot } from 'react-dom/client';
import { BrowserRouter } from 'react-router-dom';

export type ReactWrapperType = ElementType;
export type ReactWrapperRoot = Root;

export interface RenderWrapperProps {
  baseUrl: string;
  token: string;
  root: Element | null;
  router: boolean;
  data?: object;
}

export const RenderWrapper = (
  Component: ElementType,
  { baseUrl, token, data, root, router = false }: RenderWrapperProps
) => {
  const renderRoot = createRoot(root as Element);

  const renderComponents = () => (
    <BaseProvider baseUrl={baseUrl} token={token}>
      {!router ? (
        <BrowserRouter>
          <Component {...data} />
        </BrowserRouter>
      ) : (
        <Component {...data} />
      )}
    </BaseProvider>
  );

  renderRoot.render(renderComponents());

  return renderRoot;
};

export const UnmountWrapper = (root: Root | null) => {
  return root?.unmount();
};

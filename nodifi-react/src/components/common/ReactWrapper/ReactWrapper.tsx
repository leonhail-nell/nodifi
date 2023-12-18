import { BaseProviders } from '@/providers';
import { ElementType } from 'react';
import { Root, createRoot } from 'react-dom/client';
import { BrowserRouter } from 'react-router-dom';

export type ReactWrapperType = ElementType;
export type ReactWrapperRoot = Root;

export const RenderWrapper = (
  Component: ElementType,
  props: { baseUrl: string; token: string; data?: object; root: Element | null }
) => {
  const { baseUrl, token, data, root } = props;

  const renderRoot = createRoot(root as Element);
  const renderComponents = () => (
    <BaseProviders baseUrl={baseUrl} token={token}>
      <BrowserRouter>
        <Component {...data} />
      </BrowserRouter>
    </BaseProviders>
  );

  renderRoot.render(renderComponents());

  return renderRoot;
};

export const UnmountWrapper = (root: Root | null) => {
  return root?.unmount();
};

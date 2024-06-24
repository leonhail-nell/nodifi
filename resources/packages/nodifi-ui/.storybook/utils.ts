import { StoryContext } from '@storybook/react';

export const addHeightStyles = (context: StoryContext) => {
  const html = document.querySelector('html');
  const body = document.querySelector('body');
  const root = document.getElementById('storybook-root');

  if (context?.parameters?.layout !== 'fullHeight') {
    if (html && body && root) {
      html.style.height = '';
      body.style.height = '';
      root.style.height = '';
    }

    return;
  }

  if (html && body && root) {
    html.style.height = '100%';
    body.style.height = '100%';
    root.style.height = '100%';
  }
};

import { datadogRootErrorHandlers } from '@nodifi/datadog';
import React from 'react';
import ReactDOM from 'react-dom/client';
import { App } from './App';

ReactDOM.createRoot(document.getElementById('root')!, datadogRootErrorHandlers).render(
  <React.StrictMode>
    <App />
  </React.StrictMode>
);

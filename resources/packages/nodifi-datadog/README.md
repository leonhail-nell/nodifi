# DataDog Integration Package

This package provides a robust DataDog RUM and Logs integration for React applications, specifically designed to handle intermittent session recording issues.

## Issues Fixed

### 1. Configuration Timing Issues

- **Problem**: Configuration was accessed at module load time instead of runtime
- **Solution**: Implemented runtime configuration access with retry logic

### 2. Missing Error Handling

- **Problem**: No validation of required configuration values
- **Solution**: Added comprehensive validation and graceful fallbacks

### 3. Initialization Race Conditions

- **Problem**: Multiple initialization attempts could interfere with each other
- **Solution**: Implemented singleton pattern with proper state management

### 4. Missing Tracing URLs

- **Problem**: `allowedTracingUrls` was undefined
- **Solution**: Auto-configure tracing URLs based on app configuration

## Usage

### Basic Usage

```tsx
import { Datadog } from '@nodifi/datadog';

// In your app provider
<Datadog />;
```

### Debug Mode

```tsx
import { debugDatadogConfig, monitorDatadogSessions } from '@nodifi/datadog';

// Enable debugging (development only)
if (process.env.NODE_ENV === 'development') {
  debugDatadogConfig();
  monitorDatadogSessions();
}
```

### Manual Initialization

```tsx
import { initializeDatadog, initializeRum, initializeLogs } from '@nodifi/datadog';

// Initialize both RUM and Logs
const initialize = async () => {
  const { rumSuccess, logsSuccess } = await initializeDatadog();
  console.log('Initialization results:', { rumSuccess, logsSuccess });
};

// Or initialize individually
const initializeIndividually = async () => {
  const rumSuccess = await initializeRum();
  const logsSuccess = await initializeLogs();
  console.log('Individual initialization:', { rumSuccess, logsSuccess });
};
```

## Configuration

The package expects the following configuration in `window.appConfig`:

```json
{
  "datadogApplicationId": "your-app-id",
  "datadogClientToken": "your-client-token",
  "datadogService": "your-service-name",
  "datadogEnv": "prod|staging|dev",
  "datadogProxyUrl": "optional-proxy-url",
  "apiUrl": "your-api-url",
  "authUrl": "your-auth-url"
}
```

## Troubleshooting Intermittent Sessions

### Common Causes and Solutions

1. **App Config Not Available**
   - The package now waits for configuration with retry logic
   - Check browser console for configuration warnings

2. **Multiple Initialization Attempts**
   - Fixed with singleton pattern and proper state management
   - Each instance now prevents duplicate initialization

3. **Missing Required Configuration**
   - Added validation for required fields
   - Graceful fallbacks for optional configuration

4. **Network Issues**
   - Configure `datadogProxyUrl` if using a proxy
   - Check `allowedTracingUrls` configuration

### Debug Steps

1. **Check Configuration**:

   ```javascript
   import { debugDatadogConfig } from '@nodifi/datadog';
   debugDatadogConfig();
   ```

2. **Monitor Session Creation**:

   ```javascript
   import { monitorDatadogSessions } from '@nodifi/datadog';
   monitorDatadogSessions();
   ```

3. **Verify Initialization**:
   ```javascript
   import { isRumInitialized, isLogsInitialized } from '@nodifi/datadog';
   console.log('RUM initialized:', isRumInitialized());
   console.log('Logs initialized:', isLogsInitialized());
   ```

## Best Practices

1. **Single Instance**: Only include `<Datadog />` once in your app
2. **Early Initialization**: Place the component as early as possible in your component tree
3. **Environment Configuration**: Ensure all required configuration is available before app start
4. **Error Monitoring**: Monitor console output for initialization warnings/errors

## Changes Made

### Constants (`constants/index.ts`)

- Changed from static configuration to runtime configuration function
- Added validation and fallbacks
- Auto-configure tracing URLs

### Hooks (`hooks/useDatadogRum.ts`, `hooks/useDatadogLogs.ts`)

- Enhanced error handling and logging
- Added configuration validation
- Improved initialization guards

### Core Component (`core/Datadog.ts`)

- Simplified initialization logic
- Removed problematic dependency array
- Better error handling

### New Initializer (`core/DatadogInitializer.ts`)

- Functional approach with module-level state management
- Retry logic for configuration availability
- Promise-based initialization
- Enhanced error handling
- Individual and combined initialization functions

### Debug Utilities (`utils/debug.ts`)

- Configuration debugging tools
- Session monitoring capabilities
- Better troubleshooting support

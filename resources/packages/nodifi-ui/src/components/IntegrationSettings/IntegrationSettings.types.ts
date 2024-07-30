export interface IntegrationSettingsProps {
  connectorType: App.Data.Integrations.ConnectorType;
  isLender: boolean;
  enabled?: boolean;
  errorMessage?: string;
}

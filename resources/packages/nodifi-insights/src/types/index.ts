import { TypeOfInsightsEnumsInsightType } from '@nodifi/types';
import { ReactNode } from 'react';

export type FieldValue = string;

interface InsightDataItem {
  value: FieldValue;
  label?: string;
  onAccept: (value: FieldValue) => void;
}

export interface NodifiInsightsItem {
  id: string;
  label?: string;
  forId: string;
  type: string;
  isHidden: boolean;
  onAccept?: (inisight?: NodifiInsightsItem) => void;
  items: InsightDataItem[];
}

interface NodifiInsightsConfigItem {
  label?: string;
  fieldId: string;
  onAccept?: (value: FieldValue) => void;
}

interface NodifiInsightsFieldMapping {
  type: TypeOfInsightsEnumsInsightType;
  label?: string;
  items?: NodifiInsightsConfigItem[];
  onAccept?: (insight?: NodifiInsightsItem) => void;
}

export interface UseReportDataIntegrationProps {
  application?: string;
  filter?: (insight?: App.Insights.Data.Responses.InsightData) => boolean;
  config: NodifiInsightsFieldMapping[];
}

export interface UseReportDataIntegrationReturn {
  insightsItems: NodifiInsightsItem[];
  hasInsightsItems: boolean;
  showNotification?: boolean;
  handleAcceptData: (data: NodifiInsightsItem) => void;
  handleRejectData: (data: NodifiInsightsItem) => void;
  markAsSeen: (data: NodifiInsightsItem) => void;
}

export interface NodifiInsightsProps {
  tooltip?: string;
  application?: string;
  filter?: (insight?: App.Insights.Data.Responses.InsightData) => boolean;
  config: NodifiInsightsFieldMapping[];
}

export interface NodifiInsightsCardProps {
  title?: string;
  subtitle?: string;
  insight: NodifiInsightsItem;
  onAccept: () => void;
  onReject: () => void;
  renderDataPreview?: (data: InsightDataItem) => ReactNode;
  variant?: 'default' | 'compact';
}

export interface NodifiInsightsNotificationProps {
  title?: string;
  onRender: () => void;
  onClose: () => void;
}

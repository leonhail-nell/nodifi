import { InsightsEnumsInsightType } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import {
  FieldValue,
  NodifiInsightsItem,
  UseReportDataIntegrationProps,
  UseReportDataIntegrationReturn,
} from '../types';
import { useApplicationInsights } from './useApplicationInsights.hook';
import { useHideApplicationInsights } from './useHideApplicationInsights.hook';

export const useNodifiInsightsReportData = ({
  application,
  filter,
  config,
}: UseReportDataIntegrationProps): UseReportDataIntegrationReturn => {
  const { data: insightsData } = useApplicationInsights(application);
  const { mutate: hideInsight } = useHideApplicationInsights();

  const insightsItems = useMemo(() => {
    if (!insightsData || !Array.isArray(insightsData)) return [];

    const configTypes = config.map((c) => c.type);

    return insightsData
      .filter((insight, index, array) => {
        if (!configTypes.includes(insight.type)) return false;

        if (insight.type === InsightsEnumsInsightType.CreditScore) {
          const lastIndex = array.findLastIndex((i) => i.type === InsightsEnumsInsightType.CreditScore);
          return index === lastIndex;
        }

        return true;
      })
      .filter(filter ?? (() => true))
      .flatMap((insight) => {
        const configItem = config.find((c) => c.type === insight.type);

        if (!configItem) return [];

        const mergedData = insight.data
          .map((dataItem) => {
            const matchedItem = configItem?.items?.find((item) => item.fieldId === dataItem.field);

            if (!matchedItem || !dataItem.value) return null;

            return {
              value: dataItem.value ?? '',
              label: matchedItem.label || matchedItem.fieldId,
              onAccept: (value: FieldValue) => matchedItem.onAccept?.(value),
            };
          })
          .filter((item): item is NonNullable<typeof item> => item !== null);

        return {
          id: insight.id,
          type: insight.type,
          label: configItem.label,
          forId: insight.forId,
          isHidden: insight.isHidden,
          isApplied: insight.isApplied,
          items: mergedData,
          onAccept: configItem.onAccept,
        };
      });
  }, [insightsData, filter, config]);

  const flatInsightsItems = useMemo(() => insightsItems.flatMap((insight) => insight.items), [insightsItems]);

  const hasInsightsItems = useMemo(
    () => insightsItems && insightsItems.length > 0 && flatInsightsItems.length > 0,
    [insightsItems, flatInsightsItems]
  );

  const showNotification = useMemo(() => insightsItems.at(0)?.isApplied, [insightsItems]);

  const handleAcceptData = useCallback(
    (data: NodifiInsightsItem) => {
      hideInsight({ application, insight: data.id });

      data.onAccept?.(data);

      data.items.forEach((item) => item.onAccept(item.value));
    },
    [application, hideInsight]
  );

  const handleRejectData = useCallback(
    (data: NodifiInsightsItem) => {
      hideInsight({ application, insight: data.id });
    },
    [hideInsight, application]
  );

  const markAsSeen = useCallback(
    (data: NodifiInsightsItem) => {
      hideInsight({ application, insight: data.id, forceHide: true });
    },
    [hideInsight, application]
  );

  return {
    insightsItems,
    hasInsightsItems,
    showNotification,
    handleAcceptData,
    handleRejectData,
    markAsSeen,
  };
};

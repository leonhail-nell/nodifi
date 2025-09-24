import { useCallback, useMemo } from 'react';
import { FieldValue, NodifiInsightsItem, UseReportDataIntegrationProps } from '../types';
import { useApplicationInsights } from './useApplicationInsights.hook';
import { useHideApplicationInsights } from './useHideApplicationInsights.hook';

export const useNodifiInsightsReportData = ({ application, config }: UseReportDataIntegrationProps) => {
  const { data: insightsData } = useApplicationInsights(application);
  const { mutate: hideInsight } = useHideApplicationInsights();

  const insightsItems = useMemo(() => {
    if (!insightsData || !Array.isArray(insightsData)) return [];

    const configTypes = config.map((c) => c.type);

    return insightsData
      .filter((insight) => configTypes.includes(insight.type))
      .flatMap((insight) => {
        const configItem = config.find((c) => c.type === insight.type);

        if (!configItem) return [];

        const mergedData = insight.data
          .map((dataItem) => {
            const matchedItem = configItem?.items.find((item) => item.fieldId === dataItem.field);

            if (!matchedItem) return null;

            return {
              value: dataItem.value ?? '',
              label: matchedItem.label,
              onAccept: (value: FieldValue) => matchedItem.onAccept(value),
            };
          })
          .filter((item): item is NonNullable<typeof item> => item !== null);

        return {
          id: insight.id,
          type: insight.type,
          label: configItem.label,
          isHidden: insight.isHidden,
          items: mergedData,
          onAccept: configItem.onAccept,
        };
      });
  }, [insightsData, config]);

  const handleAcceptData = useCallback(
    (data: NodifiInsightsItem) => {
      hideInsight({ application, insight: data.id });

      data.onAccept?.();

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

  return {
    insightsItems,
    handleAcceptData,
    handleRejectData,
  };
};

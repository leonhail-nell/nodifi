import { t } from '@nodifi/i18n';
import { EnumsApplicationsListProduct, EnumsApplicationsListStatus } from '@nodifi/types';
import { FilterSidebarConfig } from '../types';

/**
 * Static filter configuration for Deals page.
 * All options are known upfront from enums/constants.
 *
 * Note: Dynamic options like "Assigned To" and "Lender",
 * are populated at runtime by the consuming component.
 */
export const dealsFilterConfig: FilterSidebarConfig = {
  title: 'Filters',
  fields: [
    {
      id: 'assignedTo',
      label: 'Assigned To',
      type: 'autocomplete',
      multiple: true,
      limitTags: 2,
      options: [],
    },
    {
      id: 'product',
      label: 'Product',
      type: 'autocomplete',
      multiple: true,
      limitTags: 2,
      options: Object.values(EnumsApplicationsListProduct).map((v) => ({
        id: v,
        label: v,
      })),
    },
    {
      id: 'lender',
      label: 'Lender',
      type: 'autocomplete',
      multiple: true,
      limitTags: 2,
      options: [],
    },
    {
      id: 'status',
      label: 'Status',
      type: 'autocomplete',
      multiple: true,
      limitTags: 2,
      options: Object.values(EnumsApplicationsListStatus).map((v) => ({
        id: v,
        label: t(`status.${v}`, { ns: 'applications' }),
      })),
    },
    {
      id: 'dateRange',
      label: 'Created',
      type: 'dateRange',
      fromId: 'createdFrom',
      toId: 'createdTo',
      maxDate: new Date(),
    },
    {
      id: 'showArchived',
      label: 'Show Archived',
      type: 'checkbox',
    },
  ],
};

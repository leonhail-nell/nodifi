import { FilterOption, parseAsFilterOption } from '@nodifi/ui/src/components/common/FilterSidebar';
import { createSerializer, parseAsArrayOf, parseAsBoolean } from 'nuqs';

export const businessDashboardConfig = {
  brokers: parseAsArrayOf(parseAsFilterOption),
  lastMonth: parseAsBoolean,
};

export const businessDashboardSerializer = createSerializer(businessDashboardConfig);

export const userToFilterOption = (user: App.Data.UserListData): FilterOption => ({
  id: user.id,
  label: user.name,
});

export const filterOptionToUser = (option: FilterOption): App.Data.UserListData => ({
  id: option.id,
  name: option.label,
  firstName: null,
  lastName: null,
  username: '',
  email: '',
});

import { createSerializer, parseAsArrayOf, parseAsBoolean } from 'nuqs';
import { FilterOption, parseAsFilterOption } from '../../components/common/FilterSidebar';

export const dashboardConfig = {
  brokers: parseAsArrayOf(parseAsFilterOption),
  lastMonth: parseAsBoolean,
};

export const dashboardSerializer = createSerializer(dashboardConfig);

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

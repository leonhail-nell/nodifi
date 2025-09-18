import { useRoleTreeViewModeContext } from '@nodifi/ui';
import { BusinessApplicationDefaultView } from './BusinessApplicationDefaultView.page';
import { BusinessTreeView } from './BusinessTreeView.page';

const BusinessApplicationHome = () => {
  const { isTreeView } = useRoleTreeViewModeContext();

  if (isTreeView) {
    return <BusinessTreeView />;
  }

  return <BusinessApplicationDefaultView />;
};

export default BusinessApplicationHome;

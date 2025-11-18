import { GuarantorListView } from '@/components/Application/Guarantor/GuarantorListView.component';
import { GuarantorTreeView } from '@/components/Application/Guarantor/GuarantorTreeView.component';
import { useRoleTreeViewModeContext } from '@nodifi/ui';

const GuarantorRoleTreeIndex = () => {
  const { isTreeView } = useRoleTreeViewModeContext();

  if (isTreeView) {
    return <GuarantorTreeView />;
  }

  return <GuarantorListView />;
};

export default GuarantorRoleTreeIndex;

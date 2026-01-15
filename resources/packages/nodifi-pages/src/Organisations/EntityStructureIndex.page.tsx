import { useRoleTreeViewModeContext } from '@nodifi/ui';
import EntityStructureListView from './EntityStructureListView.page';
import EntityStructureTreeView from './EntityStructureTreeView.page';

const EntityStructureIndex = () => {
  const { isTreeView } = useRoleTreeViewModeContext();

  if (isTreeView) {
    return <EntityStructureTreeView />;
  }

  return <EntityStructureListView />;
};

export default EntityStructureIndex;

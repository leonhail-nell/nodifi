import EditOutlined from '@mui/icons-material/EditOutlined';
import { Dispatch, SetStateAction, useEffect } from 'react';
import { useOutletContext } from 'react-router-dom';
import { ConsolidatedGroupOverview, PageContainer, PageContent, PageHeader, PageTitle } from '../../../components';
import { Modal } from '../../../constants';
import { useModal } from '../../../hooks';

export const ConsolidatedGroupOverviewIndex = () => {
  const [openEditConsolidatedGroupNameDialog] = useModal(Modal.EditConsolidatedGroupNameDialog);
  const [setCurrentTab, data] =
    useOutletContext<
      [Dispatch<SetStateAction<string | false>>, App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData]
    >();
  const consolidatedGroupName = data?.consolidatedGroupName || 'Consolidated Lending Group';

  useEffect(() => {
    setCurrentTab('consolidated-group');
  }, [setCurrentTab]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          title={consolidatedGroupName}
          iconButton={{
            icon: EditOutlined,
            props: {
              onClick: openEditConsolidatedGroupNameDialog,
            },
          }}
        />
      </PageHeader>
      <PageContent>
        <ConsolidatedGroupOverview
          data={data}
          consolidatedGroupName={consolidatedGroupName}
          onSuccessDeleteNode={() => setCurrentTab(false)}
        />
      </PageContent>
    </PageContainer>
  );
};
export default ConsolidatedGroupOverviewIndex;

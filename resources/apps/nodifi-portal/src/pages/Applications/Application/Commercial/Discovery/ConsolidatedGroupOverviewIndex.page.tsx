import EditOutlined from '@mui/icons-material/EditOutlined';
import {
  ConsolidatedGroupOverview,
  Modal,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useModal,
} from '@nodifi/ui';
import { Dispatch, SetStateAction, useEffect } from 'react';
import { useOutletContext } from 'react-router-dom';

const ConsolidatedGroupOverviewIndex = () => {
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
    <PageContainer size={'xl'} disableGutters={false}>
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

import EditOutlined from '@mui/icons-material/EditOutlined';
import { IconButton } from '@mui/material';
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
import { useOutletContext } from 'react-router';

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
          endAdornment={
            <IconButton onClick={openEditConsolidatedGroupNameDialog}>
              <EditOutlined />
            </IconButton>
          }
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

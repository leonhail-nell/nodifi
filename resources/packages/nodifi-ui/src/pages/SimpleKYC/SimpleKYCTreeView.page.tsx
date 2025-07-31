import Download from '@mui/icons-material/Download';
import { Box, Stack } from '@mui/material';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { useParams } from 'react-router-dom';
import { PageContainer, PageHeader, PageTitle, PageTitleProps, SimpleKYCLoadingScreen } from '../../components';
import { useGetIndividualSimpleKYC } from '../../hooks';
import { useSimpleKYCContext } from '../../providers';

export const SimpleKYCTreeViewPage = () => {
  const { selectedEntity, setSelectedEntity, setGroupsDialog } = useSimpleKYCContext();

  const [showReport, setShowReport] = useState(false);
  const [hasTreeView, setHasTreeView] = useState(true);
  const { id } = useParams();

  const entityId = useMemo(() => selectedEntity?.id || id, [selectedEntity, id]);

  const individualSKYCResponse = useGetIndividualSimpleKYC(String(entityId), !hasTreeView);

  useEffect(() => {
    if (selectedEntity?.links?.tree) return;

    setHasTreeView(false);

    if (individualSKYCResponse?.data) {
      setSelectedEntity(individualSKYCResponse?.data.data);

      if (individualSKYCResponse?.data.data.links.tree) {
        setHasTreeView(true);
      }
    }
  }, [selectedEntity, individualSKYCResponse, setSelectedEntity]);

  const iframeLoaded = useCallback(() => {
    if (hasTreeView) {
      setShowReport(true);
    }
  }, [hasTreeView]);

  const openGroupsModal = useCallback(() => {
    setGroupsDialog(true);
  }, [setGroupsDialog]);

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Export PDF',
        icon: Download,
        component: 'a',
        href: selectedEntity?.links.pdf,
        variant: 'light',
      },
      {
        label: 'New Application',
        onClick: openGroupsModal,
      },
    ];
  }, [openGroupsModal, selectedEntity]);

  return (
    <PageContainer>
      {!showReport && <SimpleKYCLoadingScreen />}
      <Stack
        direction="column"
        spacing={2}
        sx={{
          height: 'calc(100vh - 90px)',
          visibility: showReport ? 'visible' : 'hidden',
          display: showReport ? 'flex' : 'none',
        }}
      >
        <PageHeader>
          <PageTitle title="Simple KYC Report" subtitle={selectedEntity?.entity} actions={pageActions} />
        </PageHeader>
        <Box sx={{ margin: -1.5, flexGrow: 1 }}>
          <iframe
            id="tree-view-iframe"
            src={selectedEntity?.links.tree}
            width="100%"
            height="100%"
            onLoad={iframeLoaded}
          ></iframe>
        </Box>
      </Stack>
    </PageContainer>
  );
};
export default SimpleKYCTreeViewPage;

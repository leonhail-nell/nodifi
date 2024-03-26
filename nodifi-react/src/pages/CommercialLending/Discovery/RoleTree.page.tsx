import { EditSpvNameDialog, PageLoader, RoleTree as RoleTreeBlock } from '@/components';
import { NodifiEnumKindsPart } from '@/types/enums';
import { Box, Stack, Typography } from '@mui/material';
import { Dispatch, SetStateAction, useEffect, useState } from 'react';
import { useLoaderData, useOutletContext, useParams } from 'react-router-dom';
import { ReactFlowProvider } from 'reactflow';
import 'reactflow/dist/style.css';

export const RoleTree = () => {
  const { structure } = useParams();
  const [open, setOpen] = useState(false);
  const [setCurrentTab] =
    useOutletContext<
      [Dispatch<SetStateAction<string | false>>, App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData]
    >();
  const data = useLoaderData() as App.ApplicationForms.RoleTree.Data.Responses.NodeData;

  const title =
    data.kind.id === NodifiEnumKindsPart.SpecialPurposeVehicle
      ? data.meta.purpose || 'Special Purpose Vehicle'
      : 'Primary Borrower';

  const isSpv = data.kind.id === NodifiEnumKindsPart.SpecialPurposeVehicle;

  useEffect(() => {
    setCurrentTab(structure || '');
  }, [setCurrentTab, structure]);

  if (!data) {
    return <PageLoader isLoading={true} />;
  }

  return (
    <ReactFlowProvider>
      <EditSpvNameDialog
        title={'Edit Purpose'}
        purpose={data.meta.purpose}
        open={open}
        onClose={() => setOpen(false)}
      />

      <Stack textAlign={'center'} mt={5}>
        <Typography
          variant="h6"
          onClick={() => (isSpv ? setOpen(true) : undefined)}
          sx={{ cursor: isSpv ? 'pointer' : 'inherit' }}
        >
          {title}
        </Typography>
      </Stack>

      <Box
        sx={{
          padding: 0,
          width: '100%',
          height: '100%',
          display: 'flex',
          justifyContent: 'center',
          alignItems: 'center',
        }}
      >
        <RoleTreeBlock data={data} />
      </Box>
    </ReactFlowProvider>
  );
};

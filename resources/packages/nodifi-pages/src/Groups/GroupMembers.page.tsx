import AddOutlined from '@mui/icons-material/AddOutlined';
import { Button } from '@mui/material';
import {
  AddMemberDrawer,
  GroupMembersList,
  Modal,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useGetGroupMembers,
  useModal,
  useValidatedParams,
} from '@nodifi/ui';

const GroupMembers = () => {
  const { group } = useValidatedParams(['group']);
  const { data: groupMembers, isFetching } = useGetGroupMembers({ group });
  const [openAddMember] = useModal(Modal.AddMemberDrawer);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          title={'Members'}
          variant={'flexible'}
          endAdornment={
            <Button startIcon={<AddOutlined />} variant={'contained'} color={'primary'} onClick={openAddMember}>
              Add Member
            </Button>
          }
        />
      </PageHeader>
      <PageContent>
        <GroupMembersList members={groupMembers || []} isFetching={isFetching} group={group} />
        <AddMemberDrawer />
      </PageContent>
    </PageContainer>
  );
};

export default GroupMembers;

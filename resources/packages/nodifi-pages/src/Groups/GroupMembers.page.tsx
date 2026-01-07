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
  useModal,
} from '@nodifi/ui';

const GroupMembers = () => {
  const [openAddMember] = useModal(Modal.AddMemberDrawer);

  return (
    <PageContainer>
      <PageHeader>
        <PageTitle
          title={'Members'}
          endAdornment={
            <Button startIcon={<AddOutlined />} variant={'contained'} color={'primary'} onClick={openAddMember}>
              Add Member
            </Button>
          }
        />
      </PageHeader>
      <PageContent>
        <GroupMembersList />
        <AddMemberDrawer />
      </PageContent>
    </PageContainer>
  );
};

export default GroupMembers;

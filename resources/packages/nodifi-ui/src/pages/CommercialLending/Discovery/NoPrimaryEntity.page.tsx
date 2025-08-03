import { Stack } from '@mui/material';
import { PageContainer, PrimaryEntityRequiredPrompt } from '../../../components';

export interface NoPrimaryEntityProps {
  description?: string;
}

export const NoPrimaryEntity = ({ description }: NoPrimaryEntityProps) => {
  return (
    <PageContainer size="sm">
      <Stack width={'100%'} height={'100%'} direction={'row'} justifyContent={'center'} alignContent={'center'}>
        <Stack alignContent={'center'} justifyContent={'center'} width={350}>
          <PrimaryEntityRequiredPrompt description={description} />
        </Stack>
      </Stack>
    </PageContainer>
  );
};
export default NoPrimaryEntity;

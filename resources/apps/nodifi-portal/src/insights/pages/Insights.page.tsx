import { AiChat } from '@/insights/components/AiChat.component';
import { PageContainer } from '@nodifi/ui';

const Insights = () => {
  return (
    <PageContainer disableGutters={false} size={'lg'} sx={{ paddingY: 2, height: '100vh', overflow: 'hidden' }}>
      <AiChat />
    </PageContainer>
  );
};

export default Insights;

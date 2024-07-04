import { Logo, NavigationBack, PageContainer, PageContent, PageHeader, PageTitle } from '@/components';
import { Typography } from '@mui/material';
import { ReactElement } from 'react';
import { useNavigate } from 'react-router-dom';

export const TermsOfUse = (): ReactElement => {
  const navigate = useNavigate();

  return (
    <PageContainer size={'sm'}>
      <PageHeader spacing={3}>
        <Logo
          src={`${import.meta.env.VITE_S3_URL}/img/asset-finance-exchange-dark.png`}
          alt={'Asset Finance Exchange Logo'}
          display={'flex'}
          maxWidth={246}
        />
        <NavigationBack label="Back to Login" buttonProps={{ onClick: () => navigate(-1) }} />
        <PageTitle title={'Terms and Conditions of Use'} />
      </PageHeader>
      <PageContent spacing={2}>
        <Typography>
          Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus ac euismod ex. Nullam elit tortor,
          consectetur eget nisl placerat, viverra tempus quam. Duis maximus erat vel tortor vulputate porttitor.
          Pellentesque eu semper metus, et fringilla purus. Quisque ac suscipit libero. Morbi in elementum ipsum. Morbi
          rhoncus efficitur felis eu blandit. Mauris quam risus, hendrerit at risus non, bibendum convallis eros. Aenean
          sollicitudin fermentum quam eu convallis. Aenean in diam eu nibh consequat porttitor. Cras at velit a libero
          ornare elementum. Mauris eleifend magna lorem, non pellentesque elit porta a.
        </Typography>
        <Typography>
          Mauris quis sollicitudin lectus. Maecenas mollis nunc vitae urna volutpat dignissim. Proin vestibulum quam
          eget bibendum aliquet. Ut et tincidunt mauris. Vivamus quis velit mi. Aliquam eros enim, placerat id metus sit
          amet, tincidunt faucibus leo.
        </Typography>
        <Typography>
          Praesent varius ex sed lectus iaculis rutrum. Lorem ipsum dolor sit amet, consectetur adipiscing elit.
          Pellentesque tincidunt rutrum lorem, mollis porttitor mi. Nullam id diam elementum, tincidunt arcu eget,
          porttitor nulla. In ac fringilla sapien, vel consequat eros. Mauris porttitor erat id sapien sollicitudin
          rutrum. Curabitur eleifend, metus non consectetur maximus, metus odio viverra libero, sit amet maximus arcu
          ligula ut orci. Praesent ullamcorper sit amet enim in pretium. Nullam sem enim, imperdiet quis posuere vitae,
          porta at velit. Proin metus turpis, ullamcorper non leo sit amet, luctus posuere purus.
        </Typography>
        <Typography>
          Pellentesque ex massa, convallis quis arcu in, fringilla pharetra massa. Aliquam accumsan, magna non aliquam
          varius, dui erat iaculis sapien, vitae facilisis augue metus auctor augue. Nullam convallis est id sem
          venenatis gravida. Morbi vitae dui in tortor vulputate dapibus. Orci varius natoque penatibus et magnis dis
          parturient montes, nascetur ridiculus mus. Fusce eleifend lectus leo, a rutrum velit laoreet sit amet. Etiam
          sagittis orci sapien, vitae sollicitudin felis euismod sed.
        </Typography>
        <Typography>
          Proin urna erat, molestie sit amet cursus vel, efficitur a leo. Aenean eget lacinia velit, interdum pretium
          justo. Pellentesque iaculis odio leo, sed scelerisque nulla semper quis. Morbi efficitur ex nulla. In at ex
          feugiat turpis varius suscipit. Donec tortor ipsum, pharetra quis pharetra quis, maximus non magna. Proin sem
          velit, feugiat non maximus ac, sagittis sit amet ante. Proin nunc tortor, aliquam vitae purus id, pellentesque
          commodo ex.
        </Typography>
        <Typography>
          Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Fusce quis
          consectetur urna. Nam nibh nulla, varius ac gravida vitae, blandit nec quam. Duis viverra interdum facilisis.
          Proin viverra purus condimentum felis placerat, ut congue odio cursus. Nulla mauris velit, accumsan vitae
          nulla eget, vehicula tristique elit. Donec viverra, sem ac porta aliquet, leo sem fermentum sem, at varius
          nisl mi vel eros. Pellentesque sodales eros dolor, et pellentesque velit vestibulum eget. Integer in diam
          vestibulum, dapibus nisl vel, venenatis dui. Sed interdum leo vel accumsan tincidunt. Praesent feugiat orci
          justo, in pulvinar mauris molestie eu. Vestibulum ac luctus leo, id interdum ipsum. Aenean vitae ultrices
          ligula. Donec imperdiet aliquet ex, eu commodo sem eleifend ut. Sed iaculis a justo sit amet volutpat. In
          mollis mauris id scelerisque iaculis. Nam pretium ut tortor commodo aliquet. Curabitur neque libero, commodo a
          pulvinar vel, feugiat ut ligula. Ut eu metus blandit, accumsan orci ac, laoreet elit.
        </Typography>
      </PageContent>
    </PageContainer>
  );
};

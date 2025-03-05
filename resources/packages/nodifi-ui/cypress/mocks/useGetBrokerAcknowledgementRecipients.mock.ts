import { application } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useGetBrokerAcknowledgementRecipients = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/broker-acknowledgement/recipients`, () => {
    return HttpResponse.json([
      {
        id: '243858675221446656',
        name: 'Test User',
        firstName: 'Test',
        lastName: 'User',
        email: 'fake@example.com',
        mobile: '0404 040 404',
      },
    ]);
  }),
];

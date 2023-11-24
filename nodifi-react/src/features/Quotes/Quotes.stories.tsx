import { NodifiClient, withBaseProviders, withMemoryRouter } from '@/utils';
import { withNodifiTheme } from '@/utils/common/withNodifiTheme';
import type { Args, Meta, StoryFn, StoryObj } from '@storybook/react';
import { ReactElement } from 'react';
import { Quotes } from '.';

const meta = {
  title: 'Features/Quotes/Quotes',
  component: Quotes,
  parameters: {},
  decorators: [
    (Story, args) => withBaseProviders(Story, client)(args) as ReactElement,
    (Story: StoryFn, args: Args) => withMemoryRouter(Story, ['/quotes'])(args) as ReactElement,
    withNodifiTheme,
  ],
  tags: ['autodocs', 'quotes', 'form'],
} satisfies Meta<typeof Quotes>;

const client = new NodifiClient(
  'https://tenant.nodifidb.test/api/v2',
  'eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIxMSIsImp0aSI6IjA5YzIxNjVkOTJiYzRmZDQ0ODk1YTQ4MzFiYTZiZTIyNzkzNjAzYjk5NjdlYzhiZGY4ZGU1ZWRlZGM2NjA5OTMyMzI5YmU0MzM3NTVlMGIzIiwiaWF0IjoxNzAwNzk5MzM5LjY3NzAyLCJuYmYiOjE3MDA3OTkzMzkuNjc3MDIxLCJleHAiOjE3MzI0MjE3MzkuNjYyMTE3LCJzdWIiOiIyIiwic2NvcGVzIjpbXX0.DeB2sPMeUuzsJhJmaABR_BloDjM8myRCwPbOfh3RTTaMZZbabzWFhU7xdUlUMxSkfii9YmRiGm0NpR94KxyQbqjTCTCOxlr-dSwWlyNw7gUvocwi9k4jZBKK4GlETdndV1sJGoZ9wapsOHXF2djHVISUgIsia3IQPPfPXCUZrKHGTtiueeO225rhwuLFhUTVaOAG9ZRUT8ig0Ob-55AxLfSn5KeM1RQ9akQQ4pqAkRTSHBgqdNcG3HcCp-mkqG1crzc5KOB1uFx7nHK7TXv37Aqv_a-pera9MsSpBEDQvkWMVjFNW7kIn30OPWdyp_1wKsoBEoCT38bpwYurs8U3Af_BtrMUoiMhZohMQnD-cthsbfdZsRV3vQ_bSRLRx9TVPoMgFken0Dl-x1mgTPBYRV3Pn_dwTRIdEEwtV91zTmd-pOQaUGiHuepu5DOj07vSYzNk6gqDHqFc-lX7mJaBGbvmfen1e3TA2CCyB6DFDso_-jZ3LchZsvm57zXzdizDiH3v_GW4gLOAunJavV7iYZ0vHalaMBhCse1teaLFGKR09Gs-kpwScVML9hI1RF1T-x6BDiQkvtQc13T4Tq6ZJQn18UTA7lh_8EWK3O0bB5H-CCgqPZ-kvHQ6Q1bKNlFXQGCAakJ3wUWVuThRGui9263iBDAVSWhoddU1BV_wbqU'
);

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
};

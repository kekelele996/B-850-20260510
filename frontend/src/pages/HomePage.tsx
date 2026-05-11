import { useState, useEffect } from 'react';
import { useForm } from 'react-hook-form';
import { useAuth } from '../contexts/AuthContext';
import api from '../services/api';
import MessageCard from '../components/MessageCard';
import { Button } from '@/components/ui/button';
import { Textarea } from '@/components/ui/textarea';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Loader2 } from 'lucide-react';
import { toast } from 'sonner';

interface Message {
  id: number;
  content: string;
  username: string;
  user_id: number;
  created_at: string;
}

const HomePage = () => {
  const { isAuthenticated } = useAuth();
  const { register, handleSubmit, reset } = useForm();
  const [messages, setMessages] = useState<Message[]>([]);
  const [loading, setLoading] = useState(true);
  const [posting, setPosting] = useState(false);
  const [page, setPage] = useState(1);
  const [hasMore, setHasMore] = useState(true);

  const fetchMessages = async (pageNum: number) => {
    try {
      const response = await api.get(`/messages?page=${pageNum}`);
      const result = response.data.data || response.data;
      const newMessages = result.data || result;
      const meta = result.meta || response.data.meta;
      
      if (pageNum === 1) {
        setMessages(newMessages);
      } else {
        setMessages(prev => [...prev, ...newMessages]);
      }
      
      setHasMore(pageNum < (meta?.last_page || 1));
    } catch (error) {
      console.error('Failed to fetch messages', error);
      toast.error('加载留言失败，请刷新重试');
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchMessages(1);
  }, []);

  const onSubmit = async (data: any) => {
    if (!data.content?.trim()) return;

    setPosting(true);
    try {
      await api.post('/messages', { content: data.content });
      reset();
      setPage(1);
      fetchMessages(1); // Reload list to see new message
      toast.success('留言发布成功！');
    } catch (error: any) {
      const errorMsg = error.response?.data?.message || error.response?.data?.error || '发布失败，请重试';
      toast.error(errorMsg);
    } finally {
      setPosting(false);
    }
  };

  const handleDeleteMessage = async (id: number) => {
    try {
      await api.delete(`/messages/${id}`);
      setMessages(messages.filter(m => m.id !== id));
      toast.success('留言已删除');
    } catch (error: any) {
      const errorMsg = error.response?.data?.message || error.response?.data?.error || '删除失败，请重试';
      toast.error(errorMsg);
    }
  };

  const loadMore = () => {
    const nextPage = page + 1;
    setPage(nextPage);
    fetchMessages(nextPage);
  };

  return (
    <div className="flex-1 bg-gradient-to-br from-slate-50 via-blue-50/30 to-indigo-50/40">
      <div className="container mx-auto px-4 py-12 max-w-3xl">
        {/* Hero Section */}
        <div className="text-center mb-12">
          <h1 className="text-4xl md:text-5xl font-bold bg-gradient-to-r from-slate-900 via-blue-900 to-indigo-900 bg-clip-text text-transparent mb-4">
            留言板
          </h1>
          <p className="text-slate-600 text-lg">分享你的想法，记录美好时光</p>
        </div>

        {isAuthenticated && (
          <Card className="mb-8 border-0 shadow-xl bg-white/80 backdrop-blur-sm rounded-2xl overflow-hidden">
            <div className="bg-gradient-to-r from-blue-500/10 via-indigo-500/10 to-purple-500/10 p-1">
              <CardHeader className="bg-white/50">
                <CardTitle className="text-xl font-semibold text-slate-800">写下你的想法...</CardTitle>
              </CardHeader>
              <CardContent className="bg-white/50 pt-4">
                <form onSubmit={handleSubmit(onSubmit)} className="space-y-4">
                  <Textarea
                    placeholder="在这里分享你的心情、想法或任何想说的话..."
                    {...register('content', { required: true })}
                    className="resize-none min-h-[120px] bg-white/80 border-slate-200 focus:bg-white focus:border-blue-400 focus:ring-2 focus:ring-blue-400/20 transition-all rounded-xl"
                  />
                  <div className="flex justify-end">
                    <Button 
                      type="submit" 
                      disabled={posting} 
                      className="w-full sm:w-auto bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white shadow-lg hover:shadow-xl transition-all rounded-xl px-8"
                    >
                      {posting ? (
                        <span className="flex items-center">
                          <Loader2 className="mr-2 h-4 w-4 animate-spin" />
                          发布中...
                        </span>
                      ) : '发布留言'}
                    </Button>
                  </div>
                </form>
              </CardContent>
            </div>
          </Card>
        )}

        <div className="space-y-6">
          <div className="flex items-center justify-between mb-6">
            <h2 className="text-2xl font-bold text-slate-800">最新留言</h2>
            {messages.length > 0 && (
              <span className="text-sm text-slate-500 bg-slate-100 px-3 py-1 rounded-full">
                共 {messages.length} 条
              </span>
            )}
          </div>
          
          {loading && page === 1 ? (
            <div className="flex justify-center py-16">
              <Loader2 className="h-10 w-10 animate-spin text-blue-500" />
            </div>
          ) : messages.length === 0 ? (
            <Card className="border-0 shadow-lg bg-white/60 backdrop-blur-sm rounded-2xl">
              <CardContent className="py-16 text-center">
                <div className="text-6xl mb-4">💭</div>
                <p className="text-slate-600 text-lg font-medium">暂无留言，来抢沙发吧！</p>
                <p className="text-slate-400 text-sm mt-2">成为第一个分享想法的人</p>
              </CardContent>
            </Card>
          ) : (
            <div className="space-y-4">
              {messages.map((msg) => (
                <MessageCard key={msg.id} message={msg} onDelete={handleDeleteMessage} />
              ))}
            </div>
          )}

          {hasMore && !loading && (
            <div className="flex justify-center pt-6">
              <Button 
                variant="outline" 
                onClick={loadMore}
                className="rounded-xl border-slate-200 hover:bg-slate-50 shadow-sm hover:shadow-md transition-all"
              >
                加载更多
              </Button>
            </div>
          )}
        </div>
      </div>
    </div>
  );
};

export default HomePage;

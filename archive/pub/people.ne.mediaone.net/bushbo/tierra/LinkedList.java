
/*

  the machine in the garden

  file: LinkedList.java
  created March, 1997 by brian o bush, gearhead

*/


public class LinkedList
{
    private LLNode head_;
    private LLNode tail_;
    private int length;
    private long serialNo_;

    final synchronized void head(LLNode lLNode)
    {
        head_ = lLNode;
    }

    public final synchronized void insertBefore(LLIterator lLIterator, Object object)
        throws IteratorInvalidatedException
    {
        validateItr(lLIterator);
        LLNode lLNode1 = lLIterator.node();
        LLNode lLNode2 = new LLNode(object, lLNode1.prev(), lLNode1);
        if (lLNode1.prev() == null)
            head(lLNode2);
        else
            lLNode1.prev().next(lLNode2);
        lLNode1.prev(lLNode2);
        length++;
    }

    public final synchronized void to(LLIterator lLIterator, int i)
    {
        LLNode lLNode = head_;
        while (--i >= 0)
            lLNode = lLNode.next();
        lLIterator.node(lLNode);
    }

    public LinkedList()
    {
    }

    public final synchronized Object remove(LLIterator lLIterator)
        throws IteratorInvalidatedException
    {
        validateItr(lLIterator);
        LLNode lLNode = lLIterator.node();
        Object object = lLNode.element();
        length += -1;
        if (lLNode.prev() == null)
            head(lLNode.next());
        else
            lLNode.prev().next(lLNode.next());
        if (lLNode.next() == null)
            tail(lLNode.prev());
        else
            lLNode.next().prev(lLNode.prev());
        return object;
    }

    public final synchronized boolean isEmpty()
    {
        if (head_ != null)
            return false;
        else
            return true;
    }

    public final synchronized LLIterator iterator()
    {
        return new LLIterator(this, head_, serialNo_);
    }

    public final synchronized int size()
    {
        return length;
    }

    private final void validateItr(LLIterator lLIterator)
        throws IteratorInvalidatedException
    {
        if (lLIterator.serialNo() != serialNo_)
            throw new IteratorInvalidatedException();
        lLIterator.serialNo(++serialNo_);
        if (lLIterator == null)
            throw new IllegalAccessError("Null iterator");
        if (lLIterator.list() != this)
            throw new IllegalAccessError("Iterator not for this list");
        else return; // just added return...?
    }

    public final long serialNo()
    {
        return serialNo_;
    }

    public final void serialNo(long i)
    {
        serialNo_ = i;
    }

    public final synchronized void insertAfter(LLIterator lLIterator, Object object)
        throws IteratorInvalidatedException
    {
        validateItr(lLIterator);
        LLNode lLNode1 = lLIterator.node();
        LLNode lLNode2 = new LLNode(object, lLNode1, lLNode1.next());
        if (lLNode1.next() == null)
            tail(lLNode2);
        else
            lLNode1.next().prev(lLNode2);
        lLNode1.next(lLNode2);
        length++;
    }

    public final synchronized void toTail(LLIterator lLIterator)
    {
        lLIterator.node(tail_);
    }

    public final synchronized Object removeTail()
    {
        Object object = null;
        LLNode lLNode = tail_;
        if (lLNode != null)
        {
            serialNo_++;
            object = tail_.element();
            tail_ = lLNode.prev();
            if (tail_ != null)
                tail_.next(null);
            else
                head_ = null;
            length += -1;
        }
        return object;
    }

    public final synchronized void insertTail(Object object)
    {
        LLNode lLNode = new LLNode(object, tail_, null);
        if (tail_ == null)
            head_ = lLNode;
        else
            tail_.next(lLNode);
        tail_ = lLNode;
        length++;
    }

    final synchronized LLNode tail()
    {
        return tail_;
    }

    final synchronized void tail(LLNode lLNode)
    {
        tail_ = lLNode;
    }

    public final synchronized void toHead(LLIterator lLIterator)
    {
        lLIterator.node(head_);
    }

    public final synchronized Object removeHead()
    {
        Object object = null;
        LLNode lLNode = head_;
        if (lLNode != null)
        {
            serialNo_++;
            object = head_.element();
            head_ = lLNode.next();
            if (head_ != null)
                head_.prev(null);
            else
                tail_ = null;
            length += -1;
        }
        return object;
    }

    public final synchronized void insertHead(Object object)
    {
        LLNode lLNode = new LLNode(object, null, head_);
        if (head_ == null)
            tail_ = lLNode;
        else
            head_.prev(lLNode);
        head_ = lLNode;
        length++;
    }

    final synchronized LLNode head()
    {
        return head_;
    }
}
